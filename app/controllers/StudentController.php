<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * ------------------------------------------------------------------
 * StudentController
 * ------------------------------------------------------------------
 * Handles the Student Information mini-application for
 * Ruine David M. Arandia (MCC 2024 00002 - BSIT 3 F1).
 */
class StudentController extends Controller
{
	/**
	 * GET /student
	 * Student home / landing page.
	 * Visiting this page grants session access to the protected
	 * /student/profile route (see StudentMiddleware).
	 */
	public function index()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		// Walking through the home page unlocks the profile page
		$_SESSION['student_access'] = true;

		$data['page_title'] = "Ruine's Student Hub";

		$this->call->view('student_home', $data);
	}

	/**
	 * GET /student/profile (protected by StudentMiddleware)
	 * Displays the student's profile information.
	 * Data is passed from the controller to the view as an
	 * associative array, per Part C of the activity.
	 */
	public function profile()
	{
		$student = [
			'student_id' => 'MCC 2024 00002',
			'name'       => 'Ruine David M. Arandia',
			'course'     => 'BSIT 3 - F1',
			'year'       => '3rd Year',
			'section'    => 'F1',
			'email'      => 'davidarandia0715@gmail.com',
			'address'    => 'Sitio San Jose, Brgy. Balite, Calapan City, Oriental Mindoro',
			'contact'    => '0955-601-9357',
			'hobby'      => 'Playing the drums 🥁',
			'page_title' => "Ruine's Student Profile",
		];

		$this->call->view('student_profile', $student);
	}
}
