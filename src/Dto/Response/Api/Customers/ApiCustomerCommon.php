<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Customers;




class ApiCustomerCommon {
    public int $id;
    public string $name;
   
    
    public string $test;
    public string $action;
    public ?string $fio;
    public string $email;
    public bool $isEmailConfirmed;
    public bool $isAgreeNewsletter;
    public string $createdAt;
    public string $updatedAt;
}
