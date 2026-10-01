<?php

namespace App\Support;

use Livewire\Mechanisms\HandleRequests\HandleRequests;

/**
 * Makes Livewire's update endpoint work when the app is served from a subpath
 * (https://pepbandung.ac.id/kerjasama).
 *
 * Apache sets SCRIPT_NAME=/kerjasama/index.php, so Symfony reports a base URL of
 * /kerjasama and strips it before routing. That is what makes url()/route() emit
 * correctly prefixed links. Livewire, however, builds its update URI with
 * `app('url')->toRoute($route, [], false)`, and the non-absolute branch of the URL
 * generator deliberately strips the root — base path included. The browser then
 * POSTs to https://pepbandung.ac.id/livewire/update, which is a 404 on the apex
 * site, and every Livewire interaction in the Filament panel dies silently.
 *
 * Feeding the parent's path back through url() re-attaches the base path. The
 * route itself stays registered at /livewire/update so it still matches the
 * base-path-stripped path info.
 */
class SubpathHandleRequests extends HandleRequests
{
    public function getUpdateUri()
    {
        return url(parent::getUpdateUri());
    }
}
