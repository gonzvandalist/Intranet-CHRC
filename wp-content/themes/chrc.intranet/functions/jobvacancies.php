<?php


/**
 * Functionality for pages that allow users to apply for jobs.
 */
namespace LambAgency\JobVacancies
{

    /**
     * Populate the online job application form with the current vacancies.
     *
     * @param $form
     * @return mixed
     */
    function populate_vacancies( $form ) {

        foreach ( $form['fields'] as &$field ) {

            if ( $field->type != 'select' || strpos( $field->cssClass, 'populate-vacancies' ) === false ) {
                continue;
            }



            // Get a full list of current vacancies
            $vacancies = get_posts(array(
                'post_type'     => \LambAgency\PostTypes\JOBS_POST_TYPE,
                'numberposts'   => -1,
                'meta_query'    => array(
                    'relation' => 'AND',
                    array(
                        'key'       => 'job_application',
                        'value'     => 'internal',
                        'compare'   => '='
                    )
                )
            ));



            // Populate the position list
            $choices = array();

            if (count($vacancies)) {
                foreach ($vacancies as $vacancy) {
                    $jobID = get_field('job_id', $vacancy->ID);

                    $title = $jobID ? $jobID . ' - ' : '';
                    $title .= get_the_title($vacancy->ID);

                    $choices[] = [
                        'text'  => $title,
                        'value' => $title,
                    ];
                }

            } else {
                $emptyMessage   = 'There are currently no advertised vacancies, please check again soon';
                $choices[]      = [
                    'text'  => $emptyMessage,
                    'value' => $emptyMessage
                ];
            }

            $field->choices = $choices;

        }


        return $form;
    }

    add_filter( 'gform_pre_render', __NAMESPACE__ . '\populate_vacancies' );
    add_filter( 'gform_pre_validation', __NAMESPACE__ . '\populate_vacancies' );
    add_filter( 'gform_pre_submission_filter', __NAMESPACE__ . '\populate_vacancies' );
    add_filter( 'gform_admin_pre_render', __NAMESPACE__ . '\populate_vacancies' );



    /**
     * Allow the online job application form to pre-populate the form position via an "Apply Now" link.
     *
     * @param $value
     * @return string
     */
    function gformCurrentJobPosition($value) {

        $jobID = isset($_REQUEST['job']) ? (int)$_REQUEST['job'] : 0;
        if(!$jobID) {
            return $value;
        }


        $post = get_post($jobID);
        if($post->post_type == \LambAgency\PostTypes\JOBS_POST_TYPE) {
            $value = get_the_title($post->ID);
        }

        return $value;
    }

    add_filter('gform_field_value_job_position', __NAMESPACE__ . '\gformCurrentJobPosition');

}