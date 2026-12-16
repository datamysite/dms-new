<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Services;
use App\Models\Categories;
use App\Models\Blogs;
use App\Models\BlogTags;
use App\Support\Redirects\RedirectMap;
use Illuminate\Support\Facades\Schema;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically Generate an XML Sitemap';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        // A URL with an active redirect is not a page any more: leave it out.
            $redirected = [];
            if (Schema::hasTable('redirects')) {
                foreach (array_keys(RedirectMap::plain()) as $from) {
                    $redirected[rtrim($from, '/')] = true;
                }
            }
            $skip = fn (string $path) => isset($redirected[rtrim($path, '/')]);

        //Base URLs

            $sitmap = Sitemap::create();
            $sitmap->add(Url::create("/")->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/services")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/faq")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/blogs")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/client-case-studies")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/about-us")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/contact-us")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/privacy-policy")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));
            $sitmap->add(Url::create("/terms-conditions")->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setLastModificationDate(Carbon::now()));

        //Services
            $addService = function (string $path) use ($sitmap, $skip) {
                if (! $skip($path)) {
                    $sitmap->add(Url::create($path)->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setLastModificationDate(Carbon::now()));
                }
            };

            Services::where('parent_id', '0')->get()->each(function (Services $service) use ($addService) {
                $addService("/".$service->slug);

                foreach ($service->subServices as $key => $val) {
                    $addService("/".$service->slug."/".$val->slug);

                    foreach ($val->subServices as $key => $val2) {
                        $addService("/".$service->slug."/".$val->slug."/".$val2->slug);
                    }
                }
            });

        //Categories
            Categories::where('status', '1')->get()->each(function (Categories $cat) use ($sitmap) {
                if(count($cat->blogs) > 0){
                        $sitmap->add(Url::create("/blogs/".$cat->slug)->setPriority(0.51)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setLastModificationDate(Carbon::now()));
                }
            });

        //Blogs
            Blogs::where('status', '1')->get()->each(function (Blogs $blog) use ($sitmap, $skip) {
                if ($skip("/".$blog->slug)) {
                    return;
                }
                $sitmap->add(Url::create("/".$blog->slug)->setPriority(0.64)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setLastModificationDate($blog->created_at));
            });


            /*BlogTags::select('tag')->distinct()->get()->each(function (BlogTags $tags) use ($sitmap) {
                if(!empty($tags->data->id)){
                    $sitmap->add(Url::create("/tag/".$tags->data->slug)->setPriority(0.80)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setLastModificationDate(Carbon::now()));
                }
            });*/

            $sitmap->writeToFile(config('dms_admin.sitemap.path', base_path('sitemap.xml')));
    }
}
