/*!
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

(function() {
    'use strict';

    // Only run on pages where piwik object exists
    if (typeof piwik === 'undefined') {
        return;
    }

    /**
     * Check if we should apply the default segment
     */
    function shouldApplyDefaultSegment() {
        // Don't apply if user is anonymous
        if (piwik.userLogin === 'anonymous') {
            return false;
        }

        // Don't apply if no default segment is set
        if (!piwik.defaultSegment) {
            return false;
        }

        // Don't apply on admin/settings pages
        var module = broadcast.getValueFromUrl('module');
        var adminModules = ['CoreAdminHome', 'UsersManager', 'SitesManager', 'PrivacyManager',
                           'Marketplace', 'Installation', 'CorePluginsAdmin', 'DefaultViewSettings',
                           'Login', 'TwoFactorAuth', 'CustomDimensions', 'TagManager'];
        if (adminModules.indexOf(module) !== -1) {
            return false;
        }

        // Check if segment is already in URL hash
        var currentSegment = broadcast.getValueFromHash('segment');
        if (currentSegment) {
            return false;
        }

        // Also check URL query string (for initial page load)
        currentSegment = broadcast.getValueFromUrl('segment');
        if (currentSegment) {
            return false;
        }

        return true;
    }

    /**
     * Apply the default segment to the URL
     */
    function applyDefaultSegment() {
        if (!shouldApplyDefaultSegment()) {
            return;
        }

        var segment = piwik.defaultSegment;

        // Update the hash with the segment
        var hashParams = broadcast.getHashFromUrl();
        if (hashParams) {
            hashParams = broadcast.updateParamValue('segment=' + encodeURIComponent(segment), hashParams);
        } else {
            hashParams = 'segment=' + encodeURIComponent(segment);
        }

        // Use propagateNewPage to reload with the segment
        broadcast.propagateNewPage(hashParams, true);
    }

    // Apply default segment on initial page load
    $(document).ready(function() {
        // Small delay to ensure Matomo is fully initialized
        setTimeout(function() {
            applyDefaultSegment();
        }, 100);
    });

})();
