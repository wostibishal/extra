<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'type'])]
class Cms extends Model
{
  public const TYPES = [
    'logo' => 'LOGO',
    'home_banner' => 'Home Banner',
    'about_us' => 'About Us',
    'about_us_sub1' => 'About Us Sub 1',
    'about_us_sub2' => 'About Us Sub 2',
    'about_sub' => 'About sub',
    'history' => 'History',
    'arena' => 'Arena',
    'album' => 'Album',
    'testimony' => 'Testimony',
    'program_banner' => 'Program Banner',
    'facilities' => 'Facilities',
    'about_banner' => 'About banner',
    'our_journey' => 'Our Journey',
    'philosophy' => 'Philosophy',
    'tech' => 'Philosophy Technical Mastery',
    'mental' => 'Philosophy Mental Resilience',
    'character' => 'Philosophy Character First',
    'global' => 'Philosophy global standards',
    'staff' => 'Staff',
    'impact' => 'our Community Impact',
    'scholarship' => 'Our Scholarship program',
    'outreach' => 'Our OutReach',
    'athletes_no' => 'No of Athletes',
    'professional_no' => 'No of Professional',
    'satisfaction_percentage' => 'Parent Satisfaction',
    'female_percentage' => 'Female Percentage',
    'contact_banner' => 'Contact Banner',
    'get_in_touch' => 'Get In Touch',
    'visit_us' => 'Visit Us',
    'call_us' => 'Call Us',
    'common_question' => 'Common Question',
    'follow_us' => 'Follow US',
    'private_policy' => 'Private Policy',
    'term_of_Service' => 'Terms of Service',
  ];

  public function images()
  {
    return $this->hasMany(images::class, 'cms_id');
  }
  public function image()
  {
    return $this->hasOne(images::class, 'cms_id');
  }
}
