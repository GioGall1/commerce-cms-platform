<?php
declare(strict_types=1);

namespace App\Service;



use App\Dto\Requests\Site\SaveUserDataRequest;
use App\Dto\Requests\Site\UserRegistrationRequest;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\Site\SaveUserDataResponse;
use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Сервис Корзины
 */
class UserService
{
    private readonly ObjectManager               $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly UserPasswordHasherInterface $passwordHasher,
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }

    /**
     * Создать\зарегистрировать пользователя
     */
    public function createUser(UserRegistrationRequest $request): ActionSuccessResponse
    {
        $user = new User();
        $user->setEmail($request->email);
        $user->setRoles(['ROLE_USER']);

        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $request->password,
        );

        $user->setPassword($hashedPassword);
        $user->setAgreeNewsletter($request->agreeNewsletter);
        $user->setEmailConfirmed(false);

        $response = new ActionSuccessResponse();

        try {
            $this->entityManager->persist($user);
            $this->entityManager->flush();
        } catch (Exception $e) {
            $response->status = false;
            $response->message = 'Не удалось зарегистрировать пользователя.';
            $response->type = 'failed';
            $response->responseType = 'failed';
            $response->error_msg = $e->getMessage();

            return $response;
        }

        $response = new ActionSuccessResponse();
        $response->status = true;
        $response->user = $user;
        $response->message = 'Пользователь успешно зарегистрирован';

        return $response;
    }

    /**
     * Сохранить данные пользовательские (личный кабинет)
     *
     *
     */
    public function saveUserData(User $user, SaveUserDataRequest $request): SaveUserDataResponse
    {
        $user->setFio($request->fio);
        $user->setPhone($request->phone);

        $response = new SaveUserDataResponse();

        try {
            $this->entityManager->persist($user);
            $this->entityManager->flush();
        } catch (Exception) {
            $response->status = false;
            $response->message = 'Не удалось сохранить данные покупателя.';

            return $response;
        }

        $response = new SaveUserDataResponse();
        $response->status = true;

        return $response;
    }
}
