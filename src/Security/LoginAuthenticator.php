<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class LoginAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    // Nom de la route de la page de connexion
    public const LOGIN_ROUTE = 'app_login';

    public function __construct(private UrlGeneratorInterface $urlGenerator) {}

    // Vérifie l'e-mail, le mot de passe et le jeton de sécurité du formulaire
    public function authenticate(Request $request): Passport
    {
        $email = $request->getPayload()->getString('email');

        // On garde l'e-mail pour le réafficher si la connexion échoue
        $request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $email);

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($request->getPayload()->getString('password')),
            [
                new CsrfTokenBadge('authenticate', $request->getPayload()->getString('_csrf_token')),
                new RememberMeBadge(),
            ]
        );
    }

    // Que faire quand la connexion réussit
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Si l'utilisateur voulait aller sur une page protégée, on l'y renvoie
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        // Sinon, la destination dépend du rôle
        $roles = $token->getRoleNames();

        if (in_array('ROLE_ADMIN', $roles)) {
            // Admin : liste des tickets du back office
            return new RedirectResponse($this->urlGenerator->generate('app_admin_ticket_index'));
        }

        if (in_array('ROLE_STAFF', $roles)) {
            // Staff : sa liste de tickets
            return new RedirectResponse($this->urlGenerator->generate('app_staff_ticket_index'));
        }

        // Autres cas : accueil
        return new RedirectResponse($this->urlGenerator->generate('app_home'));
    }

    // Adresse de la page de connexion
    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}
