<?php

namespace LambAgency\AutomatedEmail;


/**
 * Class AutomatedEmail
 *
 * Generates a .csv file with all the UPDATE posts tagged with ToolBox Meeting Points tag and
 * sends an email to defined recipients
 * User can define the email recipients in the WP admin panel under the ToolBox Email Settings
 *
 * @package LambAgency\AutomatedEmail
 */
class AutomatedEmail
{
    function __construct()
    {
        if(is_admin()) {
            add_action('init', [$this, 'registerOptionPages'], 6);
        }

        // TEMP ACTION to fire email event when using url: http://local/chrc.intranet/testemail
       add_action('init', [$this, 'temporaryInit']);

        // Adding Cron jobs to send an email every week
        // add_filter('cron_schedules',[$this, 'addCronSchedules']);
        // add_action('sendToolboxMail', __NAMESPACE__ . '\AutomatedEmail::automateEmail');

        // if ( ! wp_next_scheduled( 'sendToolboxMail' ) ) {
        //     wp_schedule_event( time(), '1week', 'sendToolboxMail' );
        // }
    }

    /**
     * Creates a settings page in the WP admin panel
     * where user can define the recipients for the email
     *
     */

    public function registerOptionPages() {
        if (function_exists('acf_add_options_page')) {
            // Toolbox Email settings pages
           acf_add_options_page([
               'page_title'    => 'Toolbox Email Settings',
               'menu_title'    => 'Toolbox Email Settings',
               'menu_slug'     => 'toolbox-email-settings',
               'capability'    => 'edit_posts',
               'redirect'      => false,
               'autoload'      => true
           ]);
        }
    }

    /**
     *  Sets up the cron job to run at a specific time interval
     *
     * @param $schedules - time interval for the Cron jobs
     * @return array
     */

    public function addCronSchedules($schedules){
        if(!isset($schedules["1week"])){
            $schedules["1week"] = array(
                'interval' => 1*604800,
                'display' => __('Once every week'));
        }
        return $schedules;
    }


    /**
     *  This function is for testing purpose only
     */


   public static function temporaryInit()
   {

    //    if ($_SERVER['REQUEST_URI'] == '/chrc.intranet/testemail') {
            if ($_SERVER['REQUEST_URI'] == '/chrc.intranet/testemail') {
                self::automateEmail();
            }
        // }

        if ($_SERVER['REQUEST_URI'] == '/updates') {
            self::automateEmail();
        }
   }

    /**
     *  The function executes several operation in following order
     *  Runs a WP Query to retrieve all the Update Post types
     *  with toolbox meeting points tag.
     *  Creates a .CSV file with the retrieved posts
     *  Sends an email to the recipients
     *
     */

    public static function automateEmail()
    {        
        $weekDate = current_time('Y-m-d');
        $args = array(
            'post_type'      => \LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'news_articles_category',
                    'field'    => 'term_id',
                    'terms'    => array(51),
                    'operator' => 'IN',
                ),
            ),
            // 'date_query'     => array(
            //     array(
            //         'after' => $after
            //     )
            // )
        );
        $filepath = '';
        $query = new \WP_Query($args);

        // var_dump($query->have_posts()); die();

        if ($query->have_posts()) {

            $list = array(
                array('Date', 'Author', 'Title', 'Content', 'Link'),
            );

            while ($query->have_posts()) {
                $query->the_post();
                $content = get_the_content();
                $content = wp_trim_words($content, 120, '...');
                $content = wp_strip_all_tags($content);

                array_push($list, array(get_the_date('d F Y'), get_the_author(), get_the_title(), $content, get_the_permalink()));
            }

            $uploads = wp_upload_dir();
            $toolboxFolder = '/tool-box-meeting-email/';
            $uploadsDir = $uploads['basedir'] . $toolboxFolder;

            if (!is_dir($uploadsDir)) {
                mkdir($uploadsDir);
            }

            $filename = "toolBox-talking-points-" . date("Y-m-d") . ".csv";

            $filepath = $uploadsDir . $filename;

            $fileURL = $uploads['baseurl'] . $toolboxFolder . $filename;

            self::arrayToCsv($filepath, $list);
        }
        else {
            return;
        }
        wp_reset_postdata();

        // var_dump(file_exists($filepath)); die();

        if (file_exists($filepath)) {

            $mail = array();

            $recipientsList = get_field('toolbox_email_recipients', 'option');

            // var_dump($recipientsList); die();

            if(!empty($recipientsList) && $recipientsList) {

                $recipients = array();

                foreach ($recipientsList as $recipient) {
                    array_push($recipients, $recipient['user_email']);
                }
            }

            $reportUrl = add_query_arg(array(
                'week' => $weekDate,
            ), home_url('/articles-categories/toolbox-talking-points'));

            // $mail['to'] = $recipients;
            $mail['to'] = 'gonz@vandalist.com.au';
            $mail['subject'] = 'Weekly ToolBox Meeting Points';
            $mail['headers'] = array(
                'Content-Type: text/html; charset=UTF-8',
                'From: CHRC Intranet <noreply@chrchintranet.com.au>'
            );

            $mail['message'] = self::getEmailTemplate('toolbox-email', array(
                // 'csv-url' => $fileURL,
                'csv-url' => $reportUrl,
            ));

            // echo '<pre>';
            // var_dump($mail['message']);
            // echo '</pre>';
 

            $response = wp_mail($mail['to'], $mail['subject'], $mail['message'], $mail['headers']);

            // echo '<pre>';
            // var_dump($response);
            // echo '</pre>';      
        }
    }

    /**
     * Loop through array and write to file as CSV
     *
     * @param $filepath
     * @param $data
     * @param $header
     */
    public static function arrayToCsv($filepath, $data, $header = null)
    {
        $fp = fopen($filepath, 'w');

        if (!is_null($header)) {
            fputcsv($fp, $header);
        }

        foreach ($data as $fields) {

            if (is_array($fields)) {
                try {
                    fputcsv($fp, $fields);
                } catch (\Exception $ex) {
                    echo $ex->getMessage();
                }
            }
        }

        fclose($fp);
    }

    /**
     * Load email template and replace content area placeholders with content
     *
     * @param string $templateName - The name of the email template to load
     * @param array  $message      - Message content to replace ('example' => 'example content') will replace
     *                             {{example}}
     *
     * @return string - Return email html
     */
    public static function getEmailTemplate($templateName = '', $message = array())
    {

        $messageHTML = '';

        if ($templateName) {

            $templateContent = file_get_contents(TEMPLATEPATH . '/email/' . $templateName . '/index.html'); // Load template

            // Replace Content
            if ($templateContent) {

                $messageHTML = $templateContent;

                // Replace placeholder tags with content
                foreach ($message as $key => $value) {
                    $messageHTML = str_replace('{{' . $key . '}}', $value, $messageHTML);
                }

                // Replace Image Paths
                $imagePath = get_template_directory_uri() . '/email/' . $templateName . '/img/';
                $messageHTML = str_replace('{{img-path}}', $imagePath, $messageHTML);
            }
        }

        return $messageHTML;
    }
}

new AutomatedEmail();