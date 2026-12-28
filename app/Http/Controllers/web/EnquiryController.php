<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Helpers\Mailer;
use App\Http\Requests\EnquiryRequest;
use App\Http\Requests\EnquiryLiteRequest;
use App\Http\Requests\HelpRequest;
use App\Http\Requests\EnquiryPlannerRequest;

class EnquiryController extends Controller
{
    /**
     * Where the lead came from, for the team email only: the page that held the form (Referer) and the ad campaign the visitor
     * landed with (first-party cookie dms_src, set by home-v2-shell.js). Always overwrites anything the visitor posted.
     */
    private function withSource(array $data, Request $request): array
    {
        $page = (string) $request->headers->get('referer');
        $data['source_page'] = preg_match('#^https?://#i', $page) ? mb_substr($page, 0, 300) : '';
        $campaign = $request->cookie('dms_src');
        $data['source_campaign'] = is_string($campaign) ? mb_substr($campaign, 0, 300) : '';
        return $data;
    }

    public function enquiry(EnquiryRequest $request){
        $data = $this->withSource($request->all(), $request);
        $response = [];
        $status = 200;


        $n = new Enquiry;
        $n->name = $data['name'];
        $n->email = $data['email'];
        $n->phone = $data['phone'];
        $n->service = empty($data['service']) ? '' : $data['service'];
        $n->description = empty($data['description']) ? '' : $data['description'];
        $n->save();



        $mail = Mailer::sendMail('Thank You for Contacting Us | DataMySite Marketing', array($data['email']), 'DataMySite Marketing', 'web.emails.response', $data);
        $mail = Mailer::sendMail('#'.$n->id.' - New Inquiry Received! | DataMySite Marketing', ['waseem@datamysite.com', 'pooja.u@datamysite.com', 'abhishek@datamysite.com', 'adnan.a@datamysite.com'], 'DataMySite Marketing', 'web.emails.enquiry', $data);


        $response['success'] = 'success';
        $response['message'] = 'Thank you for your enquiry - We’ve received your enquiry and our team will contact you shortly.';



        return response()->json($response, 200);
    }

    public function enquiryLite(EnquiryLiteRequest $request){
        $data = $this->withSource($request->all(), $request);
        $response = [];
        $status = 200;


        $n = new Enquiry;
        $n->name = $data['name'];
        $n->email = $data['email'];
        $n->phone = $data['phone'];
        $n->service = empty($data['service']) ? '' : $data['service'];
        $n->description = empty($data['description']) ? '' : $data['description'];
        $n->save();



        $mail = Mailer::sendMail('Thank You for Contacting Us | DataMySite Marketing', array($data['email']), 'DataMySite Marketing', 'web.emails.response', $data);
        $mail = Mailer::sendMail('#'.$n->id.' - New Inquiry Received! | DataMySite Marketing', ['waseem@datamysite.com', 'pooja.u@datamysite.com', 'abhishek@datamysite.com', 'adnan.a@datamysite.com'], 'DataMySite Marketing', 'web.emails.enquiry', $data);


        $response['success'] = 'success';
        $response['message'] = 'Thank you for your enquiry - We’ve received your enquiry and our team will contact you shortly.';



        return response()->json($response, 200);
    }

    /** Lead form of the service pages (outdoor advertising planner): enquiry + budget and preferred dates. */
    public function planner(EnquiryPlannerRequest $request){
        $data = $this->withSource($request->validated(), $request);
        $data['service'] = empty($data['service']) ? 'Outdoor Advertising' : $data['service'];
        $data['budget'] = $data['budget'] ?? '';
        $data['dates'] = $data['dates'] ?? '';

        $n = new Enquiry;
        $n->name = $data['name'];
        $n->email = $data['email'];
        $n->phone = $data['phone'];
        $n->service = $data['service'];
        $n->description = $data['description'];
        $n->budget = $data['budget'] === '' ? null : $data['budget'];
        $n->preferred_dates = $data['dates'] === '' ? null : $data['dates'];
        $n->save();

        $confirmed = Mailer::sendMail('Thank You for Contacting Us | DataMySite Marketing', array($data['email']), 'DataMySite Marketing', 'web.emails.response', $data);
        Mailer::sendMail('#'.$n->id.' - New Inquiry Received! | DataMySite Marketing', ['waseem@datamysite.com', 'pooja.u@datamysite.com', 'abhishek@datamysite.com', 'adnan.a@datamysite.com'], 'DataMySite Marketing', 'web.emails.enquiry', $data);

        // reference + whether the visitor's confirmation email really went out: the thank-you popup shows both
        return response()->json([
            'success' => 'success',
            'reference' => $n->id,
            'emailed' => $confirmed,
            'message' => 'Thank you. A planner will reply within 60 minutes with available sites and prices.',
        ], 200);
    }

    public function enquiryHelp(HelpRequest $request){
        $data = $this->withSource($request->all(), $request);
        $response = [];
        $status = 200;

        $recep = ['waseem@datamysite.com', 'pooja.u@datamysite.com', 'abhishek@datamysite.com', 'adnan.a@datamysite.com'];

        $n = new Enquiry;
        $n->name = $data['name'];
        $n->email = $data['email'];
        $n->phone = $data['phone'];
        $n->service = empty($data['service']) ? '' : $data['service'];
        $n->website_link = empty($data['website_link']) ? '' : $data['website_link'];
        $n->save();

        if(!empty($recep)){
            array_push($recep,"seodms@datamysite.com");
        }


        $mail = Mailer::sendMail('Thank You for Contacting Us | DataMySite Marketing', array($data['email']), 'DataMySite Marketing', 'web.emails.response', $data);
        $mail = Mailer::sendMail('#'.$n->id.' - New Inquiry Received! | DataMySite Marketing', $recep, 'DataMySite Marketing', 'web.emails.enquiry', $data);


        $response['success'] = 'success';
        $response['message'] = 'Thank you - we’ve received your request and our team will contact you shortly.';



        return response()->json($response, 200);
    }
}
