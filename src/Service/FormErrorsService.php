<?php
declare(strict_types=1);

namespace App\Service;

use App\Dto\Errors\FormServiceErrorDto;
use Symfony\Component\Form\FormInterface;

/**
 * Сервис обработки ошибок форм.
 */
class FormErrorsService
{
    /**
     * Получает ошибки валидации формы.
     *
     * @link https://knpuniversity.com/screencast/symfony-rest2/validation-errors-response Основана на примере
     */
    public function getErrorsFromForm(FormInterface $form): FormServiceErrorDto
    {
        $errorClass = new FormServiceErrorDto();

        $commonErrors = [];
        foreach ($form->getErrors() as $error) {
            $commonErrors[] = $error->getMessage();
        }
        $errorClass->message = implode(' ', $commonErrors);

        foreach ($form->all() as $formField) {
            if ($formField instanceof FormInterface) {
                $fieldErrors = [];
                foreach ($formField->getErrors() as $fieldError) {
                    $fieldErrors[] = $fieldError->getMessage();
                }

                if (!$fieldErrors) {
                    continue;
                }

                $errorClass->errorSchema[] = (object) [
                    'name'         => $formField->getName(),
                    'errorMessage' => implode(' ', $fieldErrors),
                ];
            }
        }

        return $errorClass;
    }
}
