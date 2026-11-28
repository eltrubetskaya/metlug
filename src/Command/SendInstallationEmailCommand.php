<?php

namespace App\Command;


use Symfony\Component\Console\Attribute\AsCommand;
use App\Entity\Installation;
use App\Entity\User;
use App\Service\MailService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Routing\RouterInterface;

#[AsCommand(name: 'app:send-email:create-installation', description: 'Send Emails')]
class SendInstallationEmailCommand extends Command
{
    public function __construct(
        private readonly RouterInterface $router,
        private readonly ManagerRegistry $doctrine,
        private readonly MailService $mailService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('title', InputArgument::REQUIRED, 'Installation title')
            ->addArgument('email', InputArgument::OPTIONAL, 'email');
    }

    /**
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = $input->getArgument('email');
        $title = $input->getArgument('title');
        $io = new SymfonyStyle($input, $output);

        /** @var Installation $installation */
        $installation = $this->doctrine->getRepository(Installation::class)->findOneBy([
            'title' => $title
        ]);
        if ($installation) {
            if ($email) {
                try {
                    $this->mailService->sendMail($email, $installation->getDescription(), MailService::CREATE_INSTALLATION_TEMPLATE . $title, [
                        'title' => $installation->getDescription(),
                        'link' => $this->router->generate('installation_show', [
                            'title' => $title
                        ])
                    ]);
                } catch (\Exception $exception) {

                    $io->error('Error: ' . $exception->getMessage());

                    return Command::SUCCESS;
                }
                $io->success('Email was sent.');

                return Command::SUCCESS;
            }
            $users = $this->doctrine->getRepository(User::class)->findAll();
            foreach ($users as $user) {
                try {
                    $this->mailService->sendMail($user->getEmail(), $installation->getDescription(), MailService::CREATE_INSTALLATION_TEMPLATE . $title, [
                        'title' => $installation->getDescription(),
                        'link' => $this->router->generate('installation_show', [
                            'title' => $title
                        ])
                    ]);
                } catch (\Exception $exception) {

                    $io->error('Error: ' . $exception->getMessage());
                }
            }
            $io->success('Email was sent.');

            return Command::SUCCESS;
        }
        $io->error('Installation not found ' . $title);

        return Command::FAILURE;
    }
}
