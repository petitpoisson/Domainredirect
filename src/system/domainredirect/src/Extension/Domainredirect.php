<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.Domainredirect
 *
 * @copyright   Copyright (c) 2024 Petitpoisson (Xavier Spirlet). All rights reserved
 * @license     GNU/GPL 3 or later - http://www.gnu.org/licenses/old-licenses/gpl-3.0.html
 */

namespace Joomla\Plugin\System\Domainredirect\Extension;

use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

\defined('_JEXEC') or die;

final class Domainredirect extends CMSPlugin implements SubscriberInterface
{

    /**
     * Returns an array of events this subscriber will listen to.
     *
     * @return  array
     *
     * @since   4.3.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
        'onAfterInitialise' => 'onAfterInitialise',
        ];
    }

    public function onAfterInitialise( ): void
    {

        $app = $this->getApplication();

        // System plugin, not to be run when in CLI/API
        if (!$app->isClient('site') && !$app->isClient('administrator')) { return; }

        $targetdomain = trim((string) $this->params->get('target_domain', ''));
        $landingpage  = trim((string) $this->params->get('landingpage', ''));

        // Validate that target_domain is a valid FQDN (rejects http://, https://, paths, etc.)
        if ($targetdomain !== '' && (filter_var($targetdomain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false || !str_contains($targetdomain, '.'))) {
            $this->loadLanguage();
            $app->enqueueMessage(Text::_('TGERROR'), 'error');
            $targetdomain = '';
        }

        $current = Uri::getInstance();
        $host    = (string) $current->getHost();

        $notforadmin = (int) $this->params->get('notforadmin', 1);
        $isAdmin     = $app->isClient('administrator');

        if ($targetdomain === '') {
            $targetdomain = $host;
        }

        // Build target URL safely using Uri
        $targetUri = clone $current;
        $targetUri->setHost($targetdomain);

        if ($landingpage !== '') {
            $targetUri->setPath('/' . ltrim($landingpage, '/'));
            $targetUri->setQuery('');
            $targetUri->setFragment('');
        }

        $t = $targetUri->toString();
        
        if ($this->params->get('debugmode') == 1 ) {
            // DEBUG : Display params and do NOT redirect
            $app->enqueueMessage("<h3>Domainredirect debug</h3><br />Target domain = ".htmlspecialchars((string) $targetdomain, ENT_QUOTES, 'UTF-8')."<br />Landing page = ".htmlspecialchars((string) $landingpage, ENT_QUOTES, 'UTF-8')."<br />Is this admin ? $isAdmin<br />Do not redirect in admin ? $notforadmin<br />Original URL = ".htmlspecialchars((string) $current, ENT_QUOTES, 'UTF-8')."<br />Redirect URL = ".htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8') );
        } else if($targetdomain!="" && strtolower($host) !== strtolower($targetdomain) && ($notforadmin == 0 || $isAdmin == 0)) {
            // No debug: redirect if everything is okay
            $app->redirect($t, 301);
        }

    }
}