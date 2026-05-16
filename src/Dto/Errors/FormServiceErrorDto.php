<?php
/**
 * Ошибка, возвращаемая сервисом \App\Service\FormErrorsService.
 */

namespace App\Dto\Errors;

class FormServiceErrorDto
{
    /** @var string Общее сообщение с ошибкой для формы */
    public string $message = '';
    /** @var array Сообщения об ошибках для каждого из полей */
    public array $errorSchema = [];
}
