<?php

if (isset($templateData)) {

    echo $templateData['container'] ? '<div class="actions">' : '';

    foreach ($templateData['buttons'] as $index => $button) {
        $buttonComponent = new \LambAgency\Component\Button($button);
        $buttonComponent->getButton();
    }

    echo $templateData['container'] ? '</div>' : '';
}