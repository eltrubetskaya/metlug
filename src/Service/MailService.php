<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Exception\SessionNotFoundException;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

/**
 * Class MailService.
 */
class MailService
{
    public const CREATE_INSTALLATION_TEMPLATE = 'email/';
    public const CREATE_COMMENT_TEMPLATE = 'email/new_comment';

    public function __construct(
        protected RequestStack $requestStack,
        protected MailerInterface $mailer,
        protected string $from,
        protected Environment $templating,
    ) {
    }

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function sendMail($sendTo, string $subject, $template, array $params = []): bool
    {
        try {
            $message = (new Email())
                ->subject('The «METLUG» Theatre - ' . $subject)
                ->from($this->from)
                ->to($sendTo)
                ->html($this->renderMail($template . '.html.twig', $params))
            ;

            $this->mailer->send($message);

            return true;
        } catch (TransportExceptionInterface $e) {
            //log mail fail
            $this->addFlash('danger', 'There was a problem sending email to "' . $sendTo . '": ' . $e->getMessage());

            return false;
        }
    }

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function renderMail($name, $params): string
    {
        return $this->templating->render($name, $params);
    }

    public function getMailer(): MailerInterface
    {
        return $this->mailer;
    }

    private function addFlash(string $type, string $message): void
    {
        try {
            $session = $this->requestStack->getSession();
        } catch (SessionNotFoundException) {
            return; // e.g. when called from a console command
        }

        if ($session instanceof FlashBagAwareSessionInterface) {
            $session->getFlashBag()->add($type, $message);
        }
    }
}
