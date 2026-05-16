<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use elFinder;
use elFinderConnector;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Файловый менеджер
 */
#[Route('/admin/filemanager', name: 'filemanager_')]
final class AdminFileManagerController extends AdminBaseController
{
    private const STORAGE = 'storage';

    public function __construct(
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
        private readonly string $publicDir
    ) {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminFileManagerController',
            ]
        );
        $this->managerRegistry = $managerRegistry;
    }


    #[Route('/', name: 'index')]
    public function show(): Response
    {
        return $this->render('admin/filemanager/filemanager.html.twig', $this->getTemplateVars());
    }


    #[Route('/iframe', name: 'iframe')]
    public function iframe(): Response
    {
        return $this->render('admin/filemanager/elfinder.iframe.html.twig');
    }


    #[Route('/modal', name: 'modal')]
    public function modal(): Response
    {
        return $this->render('admin/filemanager/elfinder.modal.html.twig');
    }


    #[Route('/cke', name: 'cke')]
    public function cke(): Response
    {
        return $this->render('admin/filemanager/elfinder.cke.html.twig');
    }


    #[Route('/multiple', name: 'multiple')]
    public function multiple(): Response
    {
        return $this->render('admin/filemanager/elfinder.multiple.html.twig');
    }


    #[Route('/connector', name: 'connector')]
    public function connector(Request $request)
    {
        $url = $request->getSchemeAndHttpHost().$request->getBaseUrl().'/'.self::STORAGE;
        $opts = $this->getOpts($url);
        // Enable FTP connector netmount
        elFinder::$netDrivers['ftp'] = 'FTP';

        $connector = new elFinderConnector(
            new elFinder(
                $opts
            )
        );
        $connector->run();
    }

    private function getOpts(string $url): array
    {
        $upload_path = $this->publicDir.'/'.self::STORAGE;

        /**
         * Simple function to demonstrate how to control file access using "accessControl" callback.
         * This method will disable accessing files/folders starting from '.' (dot)
         *
         * @param string $attr attribute name (read|write|locked|hidden)
         * @param string $path absolute file path
         * @param string $data value of volume option `accessControlData`
         * @param object $volume elFinder volume driver object
         * @param bool|null $isDir path is directory (true: directory, false: file, null: unknown)
         * @param string $relpath file path relative to volume root directory started with directory separator
         *
         * @noinspection PhpMissingParamTypeInspection
         * @noinspection PhpMissingReturnTypeInspection
         * @noinspection SpellCheckingInspection
         * @noinspection PhpUnusedParameterInspection
         */
        function access($attr, $path, $data, $volume, ?bool $isDir, $relpath): ?bool
        {
            $basename = basename($path);
            return $basename[0] === '.'                  // if file/folder begins with '.' (dot)
            && strlen($relpath) !== 1           // but with out volume root
                ? !($attr == 'read' || $attr == 'write') // set read+write to false, other (locked+hidden) set to true
                : null;                                 // else elFinder decide it itself
        }

        return [
            // 'debug' => true,
            'roots' => [
                // Items volume
                [
                    'driver' => 'LocalFileSystem',           // driver for accessing file system (REQUIRED)
                    'path' => $upload_path,                 // path to files (REQUIRED)
                    'URL' => $url, // URL to files (REQUIRED)
                    'trashHash' => 't1_Lw',                     // elFinder's hash of trash folder
                    'winHashFix' => DIRECTORY_SEPARATOR !== '/', // to make hash same to Linux one on windows too
                    'uploadDeny' => ['all'],                // All Mimetypes not allowed to upload
                    'uploadAllow' => [
                        'image',
                        'text/plain',
                        'application/pdf',
                        'application/zip',
                        'application/x-zip-compressed',
                        'application/msword',
                        'application/vnd.ms-excel',
                        'video/mp4',
                        'video/x-msvideo',
                        'video/mpeg',
                        'video/webm',
                        'audio/mpeg',
                        'audio/ogg',
                        'video/ogg',
                        'application/x-shockwave-flash',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/html',
                        'text/javascript',
                        'text/css',
                        'text/markdown',
                        'text/x-markdown',
                    ],// Mimetype `image` and `text/plain` allowed to upload
                    'uploadOrder' => ['deny', 'allow'],      // allowed Mimetype `image` and `text/plain` only
                    'accessControl' => 'access'                     // disable and hide dot starting files (OPTIONAL)
                ],
                // Trash volume
                [
                    'id' => '1',
                    'driver' => 'Trash',
                    'path' => $upload_path.'/.trash/',
                    'tmbURL' => $url.'/.trash/.tmb/',
                    'winHashFix' => DIRECTORY_SEPARATOR !== '/', // to make hash same to Linux one on windows too
                    'uploadDeny' => ['all'],                // Recomend the same settings as the original volume that uses the trash
                    'uploadAllow' => [
                        'image',
                        'text/plain',
                        'application/pdf',
                        'application/zip',
                        'application/x-zip-compressed',
                        'application/msword',
                        'application/vnd.ms-excel',
                        'video/mp4',
                        'video/x-msvideo',
                        'video/mpeg',
                        'video/webm',
                        'audio/mpeg',
                        'audio/ogg',
                        'video/ogg',
                        'application/x-shockwave-flash',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/html',
                        'text/javascript',
                        'text/css',
                        'text/markdown',
                        'text/x-markdown',
                    ],// Mimetype `image` and `text/plain` allowed to upload
                    'uploadOrder' => ['deny', 'allow'],      // Same as above
                    'accessControl' => 'access',                    // Same as above
                ],
            ],
        ];
    }
}
