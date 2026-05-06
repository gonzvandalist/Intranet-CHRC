<?php if (!empty($fileAttachments)) : ?>

    <div data-component="attachments" class="component component-attachments row">
        <div class="label">Attachments</div>
        <ul>
            <?php
            foreach ($fileAttachments as $attachment) :

                if ($file = $attachment['file']) :
                    $fileTitle = $attachment['title'] ? $attachment['title'] : $file['filename'];
                    echo '<li><a href="' . $file['url'] . '" target="_blank">' . $fileTitle . '</a></li>';
                endif;
                if ($file = $attachment['file_url'] && empty($attachment['file'])) :
                    $fileTitle = $attachment['title'] ? $attachment['title'] : '';
                    echo '<li><a href="' . $attachment['file_url'] . '" target="_blank">' . $fileTitle . '</a></li>';
                endif;
            endforeach;
            ?>

        </ul>
    </div>

<?php endif; ?>