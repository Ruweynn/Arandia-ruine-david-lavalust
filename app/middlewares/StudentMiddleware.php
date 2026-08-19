<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * ------------------------------------------------------------------
 * StudentMiddleware
 * ------------------------------------------------------------------
 * Protects the /student/profile route.
 *
 * Access condition (unique to this activity):
 * A visitor is only allowed into the profile page after they have
 * loaded the Student Home page in the current browser session first
 * ($_SESSION['student_access'] is set to TRUE by StudentController::index()).
 * This mimics walking through the "front door" of the site before
 * reaching the profile room. If the session flag is missing, the
 * request is redirected back to the home page with a flash message.
 */
class StudentMiddleware
{
	/**
	 * Handle an incoming request.
	 *
	 * @param Closure $next
	 * @return mixed
	 */
	public function handle($next)
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!empty($_SESSION['student_access']) && $_SESSION['student_access'] === true) {
			// Access granted, continue on to StudentController::profile()
			return $next();
		}

		// Access denied - bounce back to the home page with a message
		$_SESSION['access_message'] = "Hold up! Please visit the Home page first before checking out my profile.";
		redirect(site_url('student'));
	}
}
