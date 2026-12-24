<?php

use App\Models\Pages;
use App\Models\Collections;
use App\Models\CollectionEntries;
use App\Models\Entries;
use App\Models\Sections;
use App\Models\Countries;
use App\Models\SectionColumns;
use App\Models\ColumnGeneral;
use App\Models\ColumnTimeline;
use App\Models\ColumnAccordion;
use App\Models\ColumnCountdown;
use App\Models\ColumnExpandTexts;
use App\Models\GranteeCategories;
use App\Models\ProjectCategories;
use App\Models\ProjectGrantees;
use App\Models\ProgramYears;
use App\Models\ProgramYearProjects;
use App\Models\ProgramYearJurors;
use App\Models\Logo;
use App\Models\Footer;
use Carbon\Carbon;

function arrowLinkSvg()
{
    return '<span class="arrow-link-arrow-wrap"><svg class="arrow-link-arrow' . (app()->getLocale() != 'en' ? ' is-rtl' : '') . '" width="26" height="24" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.2128 23.5743L11.9388 21.3256L19.8348 13.4295H0V10.1448H19.8348L11.9388 2.26142L14.2128 0L26 11.7872L14.2128 23.5743Z" fill="currentColor"/></svg></span>';
}
function ViewEntryData($entry_id)
{

    $entry = Entries::find($entry_id);

    if ($entry) {

        //Get entry labels
        $labels = getEntryLabels($entry); 

        $bgCode = $entry->ImageBgColor?->code ?? 'transparent';

        $html = '<div class="fullContainer" style="' . ($entry->type_id >= 6 ? 'background:' . $bgCode . ';' : '') . '">';

            $html .= '<div class="centerContainer">
                <div class="row align-items-stretch g-0 no-gutters">';
                    if ($entry->type_id <= 5) {
                        $heroContent = '<div class="labels">';
                        //$heroContent .= '<div class="label micro black ABCDiatypeMedium">' . $entry->type->name . '</div>';
                        foreach ($labels as $label) {
                            $heroContent .= '<div class="label micro rounded">' . $label . '</div>';
                        }
                        $heroContent .= '</div><div class="mt-3 bigger black ABCDiatypeMedium" style="padding:0px 70px;">' . getEntryTitle($entry) . '</div>';
                        if ($entry->type_id == 1) //get event button
                        {

                            //add link
                            if (!empty($entry->button_link)) {
                                $isArabic = app()->getLocale() != 'en';
                                $buttonLink = $isArabic && !empty($entry->button_link_arabic)
                                    ? $entry->button_link_arabic
                                    : $entry->button_link;
                                $buttonText = $isArabic && !empty($entry->button_value_arabic)
                                    ? $entry->button_value_arabic
                                    : $entry->button_value;
                                $arrowStyle = $isArabic ? ' style="transform: scaleX(-1);"' : '';
                                $arrowSvg = '<span class="entry-hero-cta-arrow-wrap"><svg class="entry-hero-cta-arrow" width="14" height="13" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg"' . $arrowStyle . '><path d="M14.2128 23.5743L11.9388 21.3256L19.8348 13.4295H0V10.1448H19.8348L11.9388 2.26142L14.2128 0L26 11.7872L14.2128 23.5743Z" fill="currentColor"/></svg></span>';
                                $heroContent .= '<a href="' . htmlspecialchars($buttonLink, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" class="entry-hero-diamond-trigger"><span class="entry-hero-cta mt-3 black"><span class="entry-hero-cta-text small">' . htmlspecialchars($buttonText ?? '', ENT_QUOTES, 'UTF-8') . '</span>' . $arrowSvg . '</span></a>';
                            }
                
                        }
                        if ($entry->type_id == 2) //get program status & button
                        {

                            $current = time();

                            $start_timestamp = strtotime($entry->program_start_date);
                            $end_timestamp   = strtotime($entry->program_end_date);

                            if ($end_timestamp >= $current) {

                                $daysLeft = floor(($end_timestamp - $current) / 86400);

                                //only show when program already started
                                if ($current >= $start_timestamp && $daysLeft > 0) {
                                    $arrowSvg = '<span class="entry-hero-cta-arrow-wrap"><svg class="entry-hero-cta-arrow" width="26" height="24" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.2128 23.5743L11.9388 21.3256L19.8348 13.4295H0V10.1448H19.8348L11.9388 2.26142L14.2128 0L26 11.7872L14.2128 23.5743Z" fill="currentColor"/></svg></span>';
                                    $heroContent .= '<a href="' . $entry->button_link . '" target="_blank" class="entry-hero-diamond-trigger"><span class="entry-hero-cta mt-3 black"><span class="entry-hero-cta-text big">' . $entry->button_value . '</span>' . $arrowSvg . '</span></a>';
                                }
                            }

                            //add link
                            if (!empty($entry->button_link)) {
                                $isArabic = app()->getLocale() != 'en';
                                $buttonLink = $isArabic && !empty($entry->button_link_arabic)
                                    ? $entry->button_link_arabic
                                    : $entry->button_link;
                                $buttonText = $isArabic && !empty($entry->button_value_arabic)
                                    ? $entry->button_value_arabic
                                    : $entry->button_value;
                                $arrowStyle = $isArabic ? ' style="transform: scaleX(-1);"' : '';
                                $arrowSvg = '<span class="entry-hero-cta-arrow-wrap"><svg class="entry-hero-cta-arrow" width="14" height="13" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg"' . $arrowStyle . '><path d="M14.2128 23.5743L11.9388 21.3256L19.8348 13.4295H0V10.1448H19.8348L11.9388 2.26142L14.2128 0L26 11.7872L14.2128 23.5743Z" fill="currentColor"/></svg></span>';
                                $heroContent .= '<a href="' . htmlspecialchars($buttonLink, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" class="entry-hero-diamond-trigger"><span class="entry-hero-cta mt-3 black"><span class="entry-hero-cta-text small">' . htmlspecialchars($buttonText ?? '', ENT_QUOTES, 'UTF-8') . '</span>' . $arrowSvg . '</span></a>';
                            }
                
                        }
                        if ($entry->type_id == 3) //get grantees buttons
                        {
                            $granteeArrowSvg = '<span class="entry-hero-grantee-arrow-wrap"><svg class="entry-hero-grantee-arrow" width="26" height="24" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg"' . (app()->getLocale() != 'en' ? ' style="transform: scaleX(-1);"' : '') . '><path d="M14.2128 23.5743L11.9388 21.3256L19.8348 13.4295H0V10.1448H19.8348L11.9388 2.26142L14.2128 0L26 11.7872L14.2128 23.5743Z" fill="currentColor"/></svg></span>';
                            foreach ($entry->projectGrantees($entry->id) as $grantee) {
                                $heroContent .= '<div class="mt-3 entry-hero-grantee-link-wrap"><a href="' . route('entry.view', ['entryType' => 'grantee', 'id' => $grantee["id"]]) . '" class="small black ABCDiatypeMedium square-diamond-grantee-trigger entry-hero-grantee-link"><span class="entry-hero-grantee-name small">' . (app()->getLocale() == 'en' ?  $grantee["name"] :  $grantee["name_arabic"])   . '</span>' . $granteeArrowSvg . '</a></div>';
                            }
                        }
                        $grantee_trigger = ($entry->type_id == 3 && count($entry->projectGrantees($entry->id)) > 0) ? '.square-diamond-grantee-trigger' : null;

                        

                        $html .= '<div class="col-lg-6 col-12 text-center d-flex h-100">';
                            $html .= view('frontend.btn-animation.entry-hero-square-diamond', ['bg_color' => $bgCode, 'content' => $heroContent, 'trigger_selector' => $grantee_trigger])->render();
                        $html .= '</div>

                        <div class="col-lg-6 col-12 d-flex">';
                            if ($entry->image_featured) {
                                $html .= '<img src="' . asset('storage/' . $entry->image_featured) . '" width="100%" />';
                            } else {
                                $html .= '<img src="' . asset('frontend/images/default-image-featured.png') . '" width="100%" />';
                            }
                            if((app()->getLocale() == 'en' && $entry->image_caption != '') || (app()->getLocale() != 'en' && $entry->image_caption_arabic != '')){
                                $html .= '<div class="caption micro black text-end">';
                                    $html .= app()->getLocale() == 'en' ? $entry->image_caption : $entry->image_caption_arabic;
                                $html .= '</div>';
                            }
                        $html .= '</div>';
                        
                    } else { // Resourses/News/Externals
                        $html .= '<div class="col-12">';
                            
                            $html .= '<div style="padding: 40px 0px;">
                                <div class="mt-4 huge entry-title-huge black ABCDiatypeMedium">' . getEntryTitle($entry) . '</div>';

                                $html .= '<div class="mt-4 mb-3 big black ABCDiatypeMedium">';
                                    if ($entry->type_id == 6) {
                                        $html .= formatDateLocalized(strtotime($entry->resource_date));
                                    } else if ($entry->type_id == 7) {
                                        $html .= formatDateLocalized(strtotime($entry->news_date));
                                    }
                                $html .= '</div>
                            </div>';

                            if ($entry->image_featured) {
                                $html .= '<img src="' . asset('storage/' . $entry->image_full) . '" width="100%" />';
                            } else {
                                $html .= '<img src="' . asset('frontend/images/default-image-full.png') . '" width="100%" />';
                            }
                            $html .= '<div class="mt-2 mb-3 micro black">' . (app()->getLocale() == 'en' ? $entry->image_caption : $entry->image_caption_arabic) . '</div>

                        </div>';
                    }
                $html .= '</div>
            </div>';

        $html .= '</div>';

        //show at a glance for Project & Grantee
        if ($entry->type_id == 3 || $entry->type_id == 4 ) {
            $html .= '<div class="fullContainer mt-5">
                <div class="centerContainer">
                    <div class="row">

                        <div class="col-lg-6 col-12">
                            <div class="big black ABCDiatypeMedium mb-3 mb-md-0">' . (app()->getLocale() == 'en' ? 'At-A-Glance' : 'لمحة سريعة')  . '</div>
                        </div>

                        <div class="col-lg-6 col-12">';
                            if ($entry->type_id == 3) { //Supported Project
                                $html .= '<div class="mt-1 tiny black ABCDiatypeBlack">' . (app()->getLocale() == 'en' ? 'Program' : 'برنامج')  . '</div>';
                                $html .= '<div class="mt-1"><a href="' . route('entry.view', ['entryType' => 'program', 'id' => $entry->programYears?->programYear?->program?->id]) . '" class=" noneUnderline"><span class="medium black ABCDiatypeMedium arrow-link-text">' . (app()->getLocale() == 'en' ?  $entry->programYears?->programYear?->program?->program_title :  $entry->programYears?->programYear?->program?->program_title_arabic) . '</span>' . arrowLinkSvg() . '</a></div>';

                                $categories_id = json_decode($entry->project_categories_id, true) ?? [];
                                if(!empty($categories_id)){
                                    $html .= '<div class="mt-5 tiny black ABCDiatypeBlack">' . (app()->getLocale() == 'en' ? 'Theme' : 'موضوع')  . '</div>';
                                    $categories = $entry->projectCategories($categories_id);
                                    foreach ($categories as $category) {
                                        $html .= '<div class="mt-1 medium black ABCDiatypeMedium">' . $category . '</div>';
                                    }
                                }
                            } else if ($entry->type_id == 4) { //Grantee

                                $html .= '<div class="mt-1 tiny black ABCDiatypeBlack">' . (app()->getLocale() == 'en' ? 'Projects' : 'المشاريع')  . '</div>';
                                $projectGrantees = ProjectGrantees::WHERE('grantee_id', $entry->id)->get();
                                foreach ($projectGrantees as $projectGrantee) {
                                    $html .= '<div class="mt-1"><a href="' . route('entry.view', ['entryType' => 'project', 'id' => $projectGrantee->project->id]) . '" class=" noneUnderline"><span class="medium black ABCDiatypeMedium arrow-link-text">' . (app()->getLocale() == 'en' ?  $projectGrantee->project?->project_title :  $projectGrantee->project?->project_title_arabic) . '</span>' . arrowLinkSvg() . '</a></div>';
                                }

                                $categories_id = json_decode($entry->grantee_categories_id, true) ?? [];
                                if(!empty($categories_id)){
                                    $html .= '<div class="mt-5 tiny black ABCDiatypeBlack">' . (app()->getLocale() == 'en' ? 'Theme' : 'موضوع')  . '</div>';
                                    $categories = $entry->granteeCategories($categories_id);
                                    foreach ($categories as $category) {
                                        $html .= '<div class="mt-1 medium black ABCDiatypeMedium">' . $category . '</div>';
                                    }
                                }

                            } 
                        $html .= '</div>

                    </div>
                </div>
            </div>';
        }

        return $html;
    }
}


function ViewCollection($collection_id)
{

    $collection = Collections::find($collection_id);

    if ($collection == null) {
        return '';
    }

    $collection_type_id = $collection->type_id;
    $show_name = $collection->show_name;
    $show_description = $collection->show_description;
    $show_view_all = $collection->show_view_all;
    $view_all_title = $collection->view_all_title;
    $view_all_title_arabic = $collection->view_all_title_arabic;
    $view_all_link = $collection->view_all_link;
    $view_all_link_arabic = $collection->view_all_link_arabic;
    $entries_selection = $collection->entries_selection;
    $entries_layout = $collection->entries_layout;
    $with_filters = $collection->with_filters;
    $with_featured = $collection->with_featured_image;
    $with_border_bottom = $collection->with_border_bottom;
    $entries_program_id = $collection->entries_program_id;

    $featured_image_width = $collection->featured_image_width;

    $featured_width = 0;
    $featured_margin = 0;
    if ($featured_image_width == 1) //full
    {
        $featured_width = '100%';
        $featured_margin = '0%';
    } else if ($featured_image_width == 2) //three quarter
    {
        $featured_width = '74.3%';
        $featured_margin = '25.3%';
    }

    $featured_image_bgColor = $collection->featuredImageBgColor?->code ?? '#ffffff';

    $bgColor = $collection->bgColor?->code ?? '#ffffff';

    $sliderCollection = $entries_layout == 2 ? 'sliderCollection' : '';

    //get all entries
    $entries = buildEntriesQuery($collection_id);

    $entries_id = [];
    foreach ($entries as $entry) {
        $entries_id[] = $entry->id;
    }

    $html = '<div class="collection ' . $sliderCollection . '" id="collection_' . $collection_id . '" entries_id="' . implode(",", $entries_id) . '" style="background-color:' . $bgColor . ';">';

    if (($show_name == 1 || $show_description == 1) && $featured_width != '74.3%') {
        $html .= '<div class="titleDescription mb-3 mb-lg-0">';
        if ($show_name == 1) {
            $html .= '<div class="black big ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? $collection->name : $collection->name_arabic) . '</div>';
        }
        if ($show_description == 1) {
            $html .= '<div class="topSpacerSmall black tiny ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? $collection->description : $collection->description_arabic) . '</div>';
        }
        $html .= '</div>';
    }

    if ($with_featured == 0 && $show_view_all == 1 && $featured_width != '74.3%') {
        $isArabicViewAll = app()->getLocale() != 'en';
        $html .= '<div class="viewAll mt-3">
            <a href="' . ($isArabicViewAll ? $view_all_link_arabic : $view_all_link) . '" class="view-all-link">
                <span class="black small ABCDiatypeBlack">' . ($isArabicViewAll ? $view_all_title_arabic : $view_all_title) . '</span>
                <span class="view-all-arrow-wrap' . ($isArabicViewAll ? ' rtl' : '') . '">
                    <img src="'.asset('frontend/images/view-all-btn-' . ($isArabicViewAll ? 'ar' : 'en') . '.png').'" width="12px" class="view-all-arrow">
                </span>
            </a>
        </div>';

        static $viewAllStyleOutput = false;
        if (!$viewAllStyleOutput) {
            $html .= '<style>
                .view-all-link { display: inline-flex; align-items: center; }
                .view-all-arrow-wrap { display: inline-flex; /*overflow: hidden;*/ margin-left: 6px; }
                .view-all-arrow { display: block; transition: transform 0.3s ease; }
                .view-all-link:hover .view-all-arrow { transform: translateX(4px); }
                .view-all-arrow-wrap.rtl { margin-left: 0; margin-right: 6px; }
                .view-all-link:hover .view-all-arrow-wrap.rtl .view-all-arrow { transform: translateX(-4px); }
            </style>';
            $viewAllStyleOutput = true;
        }
    }

    $html .= '<div class="clear"></div>';

    //Set Filters
    if ($with_filters == 1) {
        $html .= setCollectionFilters($collection_id, $collection_type_id, $entries_selection, $entries,$entries_program_id);
        if (!blank($collection->background_color_id)) {
            $html .= '<div class="mt-4"></div>';
        }
    }

    $html .= '<div id="collectionEntries-' . $collection_id . '"></div>';
    $html .= '<div class="mt-5 text-center d-none" id="loader-' . $collection_id . '"><div class="loader"></div></div>';


    $html .= '</div>';

    //Check shadow bottom
    if ($with_border_bottom == 1) {
        $html .= '<div class="collectionWithBorder"></div>';
    }

    $html .= '<script>

        function getFilteredEntries(collection_id,filters=""){

            $("#collectionEntries-"+collection_id).empty();
            var entries_id=$("#collection_"+collection_id).attr("entries_id");
            entries_id.split(",");
            
            $("#loader-"+collection_id).removeClass("d-none");
            $.ajax({
                url: "' . route('get.entries') . '",
                method: "POST",
                data: {
                    collection_id: collection_id,
                    entries_id: entries_id,
                    filters: filters,
                },
                success: function(response) {
                    $("#loader-"+collection_id).addClass("d-none");
                    $("#collectionEntries-"+collection_id).html(response);
                },
                error: function(xhr) {
                    if(xhr.responseJSON && xhr.responseJSON.errors){
                        alert(JSON.stringify(xhr.responseJSON.errors));
                    }
                }
            });
        }

        $(document).ready(function(){ 
            let collection_id= ' . $collection_id . '; 
            getFilteredEntries(collection_id);
            
        });

    </script>';

    return $html;
}


function ViewSection($section_id)
{

    $section = Sections::with('columns')->find($section_id);

    if ($section) {

        $sectionColumns = $section->columns;

        $colsNum = count($sectionColumns);

        $bgColor = $section->bgColor->code ?? '';
        $bgImage = $section->bg_image;

        $sectionBg = '';
        if ($bgImage != '') {
            $sectionBg = "background: url('" . asset("storage/$bgImage") . "') center no-repeat; background-size: cover;";
        } else if ($bgColor != '') {
            $sectionBg = "background:" . $bgColor . ";";
        }

        $checkPattern=false;
        foreach ($sectionColumns as $sectionColumn) {
            if ($sectionColumn->type_id == 6){$checkPattern=true;}
        }

        $html = '<div class="section ' . ($checkPattern == true ? 'desktopOnly' : '') . '" style="' . $sectionBg . '">

            <div class="row">';

                foreach ($sectionColumns as $sectionColumn) {

                    $html .= '<div class="col-lg-' . ($colsNum == 1 ? '12' : '6') . ' col-12">';

                        $colType = $sectionColumn->type_id;

                        if ($colType == 1) //Get general inputs
                        {
                            $html .= ViewColumnGeneral($sectionColumn->id, "En");
                        } else if ($colType == 2) //Get timeline
                        {
                            $html .= ViewTimeline($sectionColumn->id, "En");
                        } else if ($colType == 3) //Get accordion
                        {
                            $html .= ViewAccordion($sectionColumn->id, "En");
                        } else if ($colType == 4) //Get countdown
                        {
                            $html .= ViewCountdown($sectionColumn->id, "En");
                        } else if ($colType == 5) //Get expanding text
                        {
                            $html .= ViewExpandingText($sectionColumn->id, "En");
                        } else if ($colType == 6) //Get Pattern
                        {
                            $html .= ViewPattern($sectionColumn->id, "En");
                        }

                    $html .= '</div>';
                }

            $html .= '</div>

        </div>';

        if ($section->with_border_bottom == 1) {
            $html .= '<div class="sectionWithBorder"></div>';
        }

        return $html;
    }
}


function ViewColumnGeneral($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('generalInputs')->find($section_column_id);

    if ($column) {
        
        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<div class="row ' . $textAlign . '">';

            if ($column->width == 1) {
                $htmlColumn .= '<div class="col-lg-12 col-12">';
            } elseif ($column->width == 2) {
                $htmlColumn .= '<div class="col-lg-9 col-12">';
            } elseif ($column->width == 3) {
                $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12">';
            }

            foreach ($column->generalInputs as $generalInput) {

                $input_type_id = $generalInput->input_type_id;

                if ($input_type_id == 1) {   //title

                    $htmlColumn .= '<div class="mt-2 mb-3 md:mb-0 big black ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? $generalInput->title : $generalInput->title_arabic)  . '</div>';

                } 
                else if ($input_type_id == 2) {   //text
                    $htmlColumn .= '<div class="mt-2 mb-3 md:mb-0 small black ABCDiatype">' . (app()->getLocale() == 'en' ? $generalInput->text : $generalInput->text_arabic)  . '</div>';
                } 
                else if ($input_type_id == 3) {   //gallery
                    $galleryImages = $generalInput->gallery->images;
                    if (count($galleryImages) == 1) { //single image
                        $imageHtml = '<img src="' . asset("storage/" . $galleryImages[0]->image_path) . '" width="100%" />';
                        if (!empty($galleryImages[0]->link)) {
                            $imageHtml = '<a href="' . htmlspecialchars($galleryImages[0]->link, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">' . $imageHtml . '</a>';
                        }
                        $htmlColumn .= '<div class="mt-2 mb-3 md:mb-0">' . $imageHtml . '</div>';
                        $htmlColumn .= '<div class="mt-1 tiny black">' . (app()->getLocale() == 'en' ? $galleryImages[0]->caption : $galleryImages[0]->caption_arabic) . '</div>';
                    } else { //gallery images
                        $htmlColumn .= '<div class="mt-2 mb-3 md:mb-0 swiper gallery" id="swiper-gallery-' . $section_column_id . '">
                                    <div class="swiper-wrapper">';
                            foreach ($galleryImages as $galleryImage) {
                                $imageHtml = '<img src="' . asset("storage/" . $galleryImage->image_path) . '" width="100%" />';
                                if (!empty($galleryImage->link)) {
                                    $imageHtml = '<a href="' . htmlspecialchars($galleryImage->link, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">' . $imageHtml . '</a>';
                                }
                                $htmlColumn .= '<div class="swiper-slide">
                                    ' . $imageHtml . '
                                    <div class="topSpacerSmaller tiny black">' . (app()->getLocale() == 'en' ? $galleryImage->caption : $galleryImage->caption_arabic) . '</div>
                                </div>';
                            }
                        $htmlColumn .= '</div>
                                    <!-- Navigation Buttons -->
                                    <div class="gallery-swiper-button-next" id="gallery-swiper-button-next-' . $section_column_id . '"></div>
                                    <div class="gallery-swiper-button-prev" id="gallery-swiper-button-prev-' . $section_column_id . '"></div>
                                </div>';

                        //add swiper JS 
                        $htmlColumn .= '<script> 
                            const swiper' . $section_column_id . ' = new Swiper("#swiper-gallery-' . $section_column_id . '", {
                                //loop: true,
                                grid: {
                                    rows: 1           
                                },
                                ';
                                if(app()->getLocale() == 'en'){
                                    $htmlColumn .= 'navigation: {
                                        nextEl: "#gallery-swiper-button-next-' . $section_column_id . '",
                                        prevEl: "#gallery-swiper-button-prev-' . $section_column_id . '",
                                    },';
                                }
                                else{
                                    $htmlColumn .= 'navigation: {
                                        nextEl: "#gallery-swiper-button-prev-' . $section_column_id . '",
                                        prevEl: "#gallery-swiper-button-next-' . $section_column_id . '",
                                    },';
                                }
                                $htmlColumn .= 'effect: "slide",
                                speed: 800,
                                breakpoints: {
                                    // when window width is >= 320px
                                    576: {
                                        slidesPerView: 0.85,
                                        spaceBetween: 0
                                    },
                                    // when window width is >= 992px
                                    900: {
                                        slidesPerView: 1,
                                        spaceBetween: 20
                                    },
                                }
                            });
                        </script>';
                    }
                } 
                else if ($input_type_id == 4) {   //video
                    $htmlColumn .= '<div class="mt-2 mb-3 md:mb-0"><div class="video-wrap"><iframe src="' . $generalInput->video . '" ></iframe></div></div>';
                } 
                else if ($input_type_id == 5) {   //button

                    $textAlign = $generalInput->button_link == null ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

                    $isArabicBtn = app()->getLocale() != 'en';
                    $btnLink = $isArabicBtn && !empty($generalInput->button_link_arabic)
                        ? $generalInput->button_link_arabic
                        : ($generalInput->button_link ?? '#');
                    $btnLabel = $isArabicBtn && !empty($generalInput->button_value_arabic)
                        ? $generalInput->button_value_arabic
                        : $generalInput->button_value;

                    $trackAttrs = ' data-track="button"'
                        . ' data-label="' . htmlspecialchars(strip_tags($btnLabel ?? ''), ENT_QUOTES, 'UTF-8') . '"'
                        . ' data-section="' . (int) $section_column_id . '"'
                        . (!empty($generalInput->fb_event) ? ' data-fb-event="' . htmlspecialchars($generalInput->fb_event, ENT_QUOTES, 'UTF-8') . '"' : '');

                    $htmlColumn .= '<div class="mt-3 mb-3 md:mb-0">
                        <a href="' . htmlspecialchars($btnLink, ENT_QUOTES, 'UTF-8') . '" target="_blank"' . $trackAttrs . '>' . getEntryBtnShape($generalInput->button_value, $generalInput->button_value_arabic, $generalInput->shape?->name, $generalInput->shapeHover?->name, $generalInput->buttonColor->code, $generalInput->buttonHoverColor->code, $generalInput->buttonBgColor->code, $generalInput->buttonHoverBgColor->code) . '</a>
                    </div>';
                }
            }

            $htmlColumn .= '</div>

        </div>';
    }

    return $htmlColumn;
}


function ViewTimeline($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('timelines.percentages.color')->find($section_column_id);

    if ($column) {

        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<div class="timelines ' . $textAlign . '">

            <div class="row">';

                if ($column->width == 1) {
                    $htmlColumn .= '<div class="col-lg-12 col-12">';
                } elseif ($column->width == 2) {
                    $htmlColumn .= '<div class="col-lg-9 col-12">';
                } elseif ($column->width == 3) {
                    $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12">';
                }

                foreach ($column->timelines as $timeline) {

                    $htmlColumn .= '<div class="timeline mb-5">
                        <div class="row">

                            <div class="col-lg-4 col-12 ">
                                <div class="black big ABCDiatypeMedium mb-2">
                                    <img src="' . asset('frontend/images/diamond.png') . '" width="40px" />&nbsp;&nbsp;
                                    ' . $timeline->date . '
                                </div>
                            </div>

                            <div class="col-lg-8 col-12">
                                <div class="timeline-percentages-wrapper">';
                                    $percentageIndex = 0;
                                    foreach ($timeline->percentages as $key => $percentage) {
                                        $uniqueId = 'timeline-' . $timeline->id . '-percentage-' . $percentageIndex;
                                        $percentageColor = $percentage->color->code ?? '#010101';
                                        $percentageValue = $percentage->percentage ?? 0;

                                        $htmlColumn .= '<div class="percentage-column ' . ($percentageIndex == 0 ? 'active' : 'd-none') . '" 
                                                            data-percentage-id="' . $uniqueId . '" 
                                                            data-percentage-value="' . $percentageValue . '" 
                                                            data-percentage-color="' . $percentageColor . '"
                                                            data-timeline-id="' . $timeline->id . '">

                                                        <div class="percentage-text big black mt-1 mb-5">' . (app()->getLocale() == 'en' ? $percentage->text : $percentage->text_arabic) . '</div>';

                                        if ($percentage->percentage != 0) {
                                            $diamondCount = 0;
                                            $totalDiamonds = 100;
                                            $coloredDiamonds = min($percentageValue, $totalDiamonds);

                                            $htmlColumn .= '<div class="diamonds-grid" data-percentage-color="' . $percentageColor . '">';
                                            for ($i = 1; $i <= 10; $i++) {
                                                for ($j = 1; $j <= 10; $j++) {
                                                    $diamondCount++;
                                                    $isColored = $diamondCount <= $coloredDiamonds;
                                                    $diamondClass = $isColored ? 'diamond-colored' : 'diamond-default';
                                                    $diamondFillColor = $isColored ? $percentageColor : '#010101';

                                                    $htmlColumn .= '<span class="diamond-wrapper">
                                                                        <svg width="100%" height="100%" viewBox="0 0 308 308" fill="none" xmlns="http://www.w3.org/2000/svg" 
                                                                            class="diamond-percentage ' . $diamondClass . '" 
                                                                            data-diamond-index="' . $diamondCount . '"
                                                                            data-is-colored="' . ($isColored ? '1' : '0') . '"
                                                                            data-diamond-color="' . $diamondFillColor . '">
                                                                            <rect y="153.999" width="217.787" height="217.787" transform="rotate(-45 0 153.999)" fill="' . $diamondFillColor . '"/>
                                                                        </svg>
                                                                    </span>';
                                                }
                                                $htmlColumn .= '<br />';
                                            }
                                            $htmlColumn .= '</div>';
                                        }

                                        $htmlColumn .= '</div>';
                                        $percentageIndex++;
                                    }

                                $htmlColumn .= '</div>

                            </div>
                        </div>
                    </div>';
                }

                $htmlColumn .= '<div class="verticalLine"></div>

                </div>

            </div>

        </div>';

        $htmlColumn .= '<script>
            (function() {
                document.addEventListener("DOMContentLoaded", function() {
                    
                    const timelineWrappers = document.querySelectorAll(".timeline-percentages-wrapper");
                    
                    timelineWrappers.forEach(function(wrapper) {
                        const percentageColumns = wrapper.querySelectorAll(".percentage-column");
                        
                        if (percentageColumns.length === 0) return;
                        
                        let currentIndex = 0;
                        
                        function resetDiamondsToBlack(column) {
                            const allDiamonds = column.querySelectorAll(".diamond-percentage rect");
                            allDiamonds.forEach(function(rect) {
                                rect.setAttribute("fill", "#010101");
                            });
                        }
                        
                        function lightUpDiamondsSequentially(column) {
                            const diamondsGrid = column.querySelector(".diamonds-grid");
                            if (!diamondsGrid) return;
                            
                            const color = diamondsGrid.getAttribute("data-percentage-color") || "#010101";
                            const coloredDiamonds = column.querySelectorAll(".diamond-percentage[data-is-colored=\"1\"]");
                            const defaultDiamonds = column.querySelectorAll(".diamond-percentage[data-is-colored=\"0\"]");
                            
                            const lightGrey = "#EEEEEE";
                            
                            resetDiamondsToBlack(column);
                            
                            
                            coloredDiamonds.forEach(function(diamond, index) {
                                const rect = diamond.querySelector("rect");
                                if (rect) {
                                    setTimeout(function() {
                                        rect.setAttribute("fill", color);
                                    }, index * 10); 
                                }
                            });
                            
                            
                            const delayAfterColored = coloredDiamonds.length * 10;
                            defaultDiamonds.forEach(function(diamond, index) {
                                const rect = diamond.querySelector("rect");
                                if (rect) {
                                    setTimeout(function() {
                                        rect.setAttribute("fill", lightGrey);
                                    }, delayAfterColored + (index * 5)); 
                                }
                            });
                        }
                        
                        
                        function showNextColumn() {
                            const currentColumn = percentageColumns[currentIndex];
                            
                            
                            currentColumn.classList.add("exiting");
                            
                            
                            setTimeout(function() {
                                
                                currentColumn.classList.add("d-none");
                                currentColumn.classList.remove("active", "exiting");
                                
                                
                                currentIndex = (currentIndex + 1) % percentageColumns.length;
                                
                                const nextColumn = percentageColumns[currentIndex];
                                
                                
                                const textElement = nextColumn.querySelector(".percentage-text");
                                
                                
                                if (textElement) {
                                    textElement.classList.remove("slide-up-end");
                                    textElement.classList.add("slide-up-start");
                                    
                                    textElement.style.transform = "translateY(120px)";
                                    textElement.style.opacity = "0";
                                }
                                
                                
                                nextColumn.classList.remove("d-none");
                                nextColumn.classList.add("active", "entering");
                                
                            
                                resetDiamondsToBlack(nextColumn);
                                
                                
                                if (textElement) {
                                    
                                    void textElement.offsetHeight;
                                    
                                    
                                    textElement.style.transform = "";
                                    textElement.style.opacity = "";
                                    
                                    
                                    setTimeout(function() {
                                        textElement.classList.remove("slide-up-start");
                                        textElement.classList.add("slide-up-end");
                                    }, 50);
                                }
                                
                                
                                setTimeout(function() {
                                    nextColumn.classList.remove("entering");
                                    
                                    
                                    lightUpDiamondsSequentially(nextColumn);
                                }, 100);
                            }, 300); 
                        }
                        
                        
                        if (percentageColumns.length > 0) {
                            const firstColumn = percentageColumns[0];
                            firstColumn.classList.add("active");
                            
                            const firstText = firstColumn.querySelector(".percentage-text");
                            if (firstText) {
                                firstText.classList.remove("slide-up-start");
                                firstText.classList.add("slide-up-end");
                                
                                firstText.style.transform = "translateY(0)";
                                firstText.style.opacity = "1";
                            }
                            
                            const diamondsGrid = firstColumn.querySelector(".diamonds-grid");
                            if (diamondsGrid) {
                                const color = diamondsGrid.getAttribute("data-percentage-color") || "#010101";
                                const coloredDiamonds = firstColumn.querySelectorAll(".diamond-percentage[data-is-colored=\"1\"]");
                                const defaultDiamonds = firstColumn.querySelectorAll(".diamond-percentage[data-is-colored=\"0\"]");
                                const lightGrey = "#EEEEEE";
                                
                                coloredDiamonds.forEach(function(diamond) {
                                    const rect = diamond.querySelector("rect");
                                    if (rect) {
                                        rect.setAttribute("fill", color);
                                    }
                                });
                                
                                defaultDiamonds.forEach(function(diamond) {
                                    const rect = diamond.querySelector("rect");
                                    if (rect) {
                                        rect.setAttribute("fill", lightGrey);
                                    }
                                });
                            }
                        }
                        
                        if (percentageColumns.length > 1) {
                            setInterval(showNextColumn, 5000);
                        }
                    });
                });
            })();
            (function() {
                function alignTimelineLines() {
                    document.querySelectorAll(".timelines").forEach(function(block) {
                        var line = block.querySelector(".verticalLine");
                        var img = block.querySelector(".timeline img");
                        if (!line || !img || !line.offsetParent) return;
                        var parentRect = line.offsetParent.getBoundingClientRect();
                        var imgRect = img.getBoundingClientRect();
                        var center = imgRect.left + imgRect.width / 2 - parentRect.left;
                        var half = line.offsetWidth / 2;
                        line.style.setProperty("left", (center - half) + "px", "important");
                        line.style.setProperty("right", "auto", "important");
                    });
                }
                window.addEventListener("load", alignTimelineLines);
                window.addEventListener("resize", alignTimelineLines);
                document.addEventListener("DOMContentLoaded", alignTimelineLines);
            })();
        </script>';
    }

    return $htmlColumn;
}


function ViewAccordion($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('accordions')->find($section_column_id);

    if ($column) {

        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<style>
            .accordion-smooth .accordion-header { display: flex; align-items: center; justify-content: space-between; cursor: pointer; padding: 0.5rem 0; gap: 0.75rem; }
            .accordion-smooth .accordion-title { flex: 1; }
            .accordion-smooth .accordion-arrow { flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
            .accordion-smooth .accordion-arrow img { width: 30px; height: auto; transition: transform 0.35s ease-out; }
            .accordion-smooth .accordion-item.open .accordion-arrow img { transform: rotate(180deg); }
            .accordion-smooth .accordion-collapse { display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.35s ease-out; }
            .accordion-smooth .accordion-item.open .accordion-collapse { grid-template-rows: 1fr; }
            .accordion-smooth .accordion-inner { overflow: hidden; min-height: 0; }
            .accordion-smooth .accordion-text { padding-top: 0.5rem; padding-bottom: 0.75rem; }
        </style>';

        $htmlColumn .= '<div class="row ' . $textAlign . '">';

            if ($column->width == 1) {
                $htmlColumn .= '<div class="col-lg-12 col-12 accordion-smooth">';
            } elseif ($column->width == 2) {
                $htmlColumn .= '<div class="col-lg-9 col-12 accordion-smooth">';
            } elseif ($column->width == 3) {
                $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12 accordion-smooth">';
            }

                foreach ($column->accordions as $key => $accordion) {
                    $isFirst = ($key === 0);
                    $openClass = $isFirst ? ' open accordion-always-open' : '';
                    
                    $htmlColumn .= '<div class="accordion-item mb-2' . $openClass . '">
                        <div class=" accordion-header">
                            <div class="accordion-title medium black ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? $accordion->title : $accordion->title_arabic) . '</div>';
                    if (!$isFirst) {
                        $htmlColumn .= '<div class="accordion-arrow">
                                <img src="' . asset('frontend/images/arrow-down.png') . '" alt="" width="30" height="30" />
                            </div>';
                    }
                    $htmlColumn .= '</div>
                        <div class="accordion-collapse">
                            <div class="accordion-inner">
                                <div class="accordion-text small black">' . (app()->getLocale() == 'en' ? $accordion->text : $accordion->text_arabic) . '</div>
                            </div>
                        </div>
                    </div>';
                }

            $htmlColumn .= '</div>

        </div>';
    }

    static $accordionScriptOutput = false;
    if (!$accordionScriptOutput) {
        $htmlColumn .= '<script>
            $(document).ready(function(){
                $(document).on("click", ".accordion-smooth .accordion-header", function(){
                    var $item = $(this).closest(".accordion-item");
                    if (!$item.hasClass("accordion-always-open")) {
                        $item.toggleClass("open");
                    }
                });
            });
        </script>';
        $accordionScriptOutput = true;
    }

    return $htmlColumn;
}


function ViewCountdown($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('countdowns')->find($section_column_id);

    if ($column) {

        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<div class="row ' . $textAlign . '">';

        if ($column->width == 1) {
            $htmlColumn .= '<div class="col-lg-12 col-12">';
        } elseif ($column->width == 2) {
            $htmlColumn .= '<div class="col-lg-9 col-12">';
        } elseif ($column->width == 3) {
            $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12">';
        }

        foreach ($column->countdowns as $countdown) {

            $end = Carbon::parse("{$countdown->end_date} {$countdown->end_time}");
            $now = now();

            if ($now->gte($end)) {
                $days  = 0;
                $hours = 0;
            } else {
                // Full integer days
                $days = (int) $now->diffInDays($end);

                // Remaining full hours AFTER days
                $hours = (int) $now->copy()
                    ->addDays($days)
                    ->diffInHours($end);
            }

            $htmlColumn .= '<div class="coutdown">
                    
                <div class="big black ABCDiatypeMedium text-center">' . (app()->getLocale() == 'en' ? $countdown->title : $countdown->title_arabic) . '</div>

                <div class="row mt-5 align-items-center">
                    <div class="md:mt-4 col-12 col-lg-4 text-center md:text-end mb-2 mb-md-0">
                        <div class="huge black ABCDiatypeMedium">' . $days . '</div>
                        <div class="big black ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? 'Day(s)' : 'يوم') . '</div>
                    </div>
                    <div class="md:mt-4 col-12 col-lg-4 text-center mb-2 mb-md-0">
                        <a href="  ' . (app()->getLocale() == 'en' ?  ($countdown->button_link ?? '#') :  ($countdown->button_link_arabic ?? '#')) . '" target="_blank">' . getEntryBtnShape($countdown->button_value, $countdown->button_value_arabic, $countdown->shape?->name, $countdown->shapeHover?->name, $countdown->buttonColor->code, $countdown->buttonHoverColor->code, $countdown->buttonBgColor->code, $countdown->buttonHoverBgColor->code) . '</a>
                    </div>
                    <div class="md:mt-4 col-12 col-lg-4 text-center md:text-start">
                        <div class="huge black ABCDiatypeMedium">' . @$hours . '</div>
                        <div class="big black ABCDiatypeMedium">' . (app()->getLocale() == 'en' ? 'Hour(s)' : 'ساعة') . '</div>
                    </div>
                </div>
                
            </div>';
        }

        $htmlColumn .= '</div>

            </div>';
    }

    return $htmlColumn;
}


function ViewExpandingText($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('expandingTexts')->find($section_column_id);

    if ($column) {

        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<div class="topSpacer row ' . $textAlign . '" id="expandingTextContainer">';

        if ($column->width == 1) {
            $htmlColumn .= '<div class="col-lg-12 col-12">';
        } elseif ($column->width == 2) {
            $htmlColumn .= '<div class="col-lg-9 col-12">';
        } elseif ($column->width == 3) {
            $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12">';
        }

        foreach ($column->expandingTexts as $expandingText) {

            $htmlColumn .= '<div class="expandingText clickable mb-3 bigger black ABCDiatype ' . ($expandingText->visible == '1' ? '' : 'hiddenText d-none') . '" data-expanding-block>';
            $htmlColumn .= '<span class="expandingText-inner bigger black ABCDiatype">' . (app()->getLocale() == 'en' ? $expandingText->text : $expandingText->text_arabic) . '</span>';
            $htmlColumn .= '</div>';
        }

        $htmlColumn .= '</div>

            </div>
            
            <div class="topSpacer">&nbsp;</div>';
    }

    //add script + expand-from-center styles
    $htmlColumn .= '<style>
            .expandingText[data-expanding-block] { overflow: hidden; transition: max-height 0.5s ease-out; }
            .expandingText[data-expanding-block].expand-from-center { max-height: 0; }
            .expandingText[data-expanding-block].expand-from-center .expandingText-inner { display: block; transform: scaleY(0); transform-origin: center; transition: transform 0.5s ease-out; }
            .expandingText[data-expanding-block].expanded .expandingText-inner { transform: scaleY(1); }
        </style>';
    $htmlColumn .= '<script>

            $(document).on("click", "#expandingTextContainer", function () {

                const nextHidden = $(this).find(".expandingText.hiddenText:first");
                if (!nextHidden.length) return;

                nextHidden.removeClass("hiddenText d-none").addClass("expand-from-center");
                nextHidden[0].style.maxHeight = "0";

                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        const fullHeight = nextHidden[0].scrollHeight;
                        nextHidden[0].style.maxHeight = fullHeight + "px";
                        nextHidden.addClass("expanded");

                        const el = nextHidden[0];
                        el.addEventListener("transitionend", function te(e) {
                            if (e.propertyName === "max-height") {
                                el.removeEventListener("transitionend", te);
                                nextHidden.removeClass("expand-from-center expanded").css("max-height", "");
                            }
                        });
                    });
                });
            });
        </script>';

    return $htmlColumn;
}


function ViewPattern($section_column_id)
{

    $htmlColumn = '';

    $column = SectionColumns::with('patterns')->find($section_column_id);

    if ($column) {

        $section = \App\Models\Sections::with('bgColor')->find($column->section_id);
        $overlayFill = ($section && $section->bgColor && !empty($section->bgColor->code)) ? $section->bgColor->code : 'transparent';

        $textAlign = $column->alignment_id == 1 ? 'text-left' : ($column->alignment_id == 2 ? 'text-right' : 'text-center');

        $htmlColumn .= '<div class="row ' . $textAlign . ' desktopOnly">';

            if ($column->width == 1) {
                $htmlColumn .= '<div class="col-lg-12 col-12">';
            } elseif ($column->width == 2) {
                $htmlColumn .= '<div class="col-lg-9 col-12">';
            } elseif ($column->width == 3) {
                $htmlColumn .= '<div class="col-lg-3"></div><div class="col-lg-6 col-12">';
            }

                $htmlColumn .= '<div class="row">';
                    $hasAnimatedPatterns = false;
                    foreach ($column->patterns as $pattern) {

                        $text = $pattern->text;
                        $text_arabic = $pattern->text_arabic;
                        $animation_style = $pattern->animation_style;
                        $style = isset($animation_style) && $animation_style !== '' ? (int) $animation_style : 0;
                        if ($style === 1 || $style === 2) {
                            $hasAnimatedPatterns = true;
                        }

                        $displayText = app()->getLocale() == 'en' ?  $text :$text_arabic;                        

                        $displayText = $displayText ?? '';
                        $displayText = strip_tags($displayText, '<p><br><strong><em><b><i><a><ul><ol><li><span>');

                        $htmlColumn .= '<div class="col-lg-4 pattern-box-col"><div class="pattern-box-wrapper" data-animation-style="' . $style . '">';
                        $htmlColumn .= '<div class="pattern-box-inner">';
                        $htmlColumn .= '<div class="pattern-box-svg">' . file_get_contents(public_path('frontend/images/pattern.svg')) . '</div>';
                        if ($style === 1) {
                            $htmlColumn .= '<div class="pattern-box-overlay pattern-box-overlay-diamond" aria-hidden="true">';
                            $htmlColumn .= '<svg class="pattern-box-diamond" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M50 2 L98 50 L50 98 L2 50 Z" fill="#000" stroke="#000" stroke-width="3"/></svg>';
                            $htmlColumn .= '<div class="pattern-box-text pattern-box-text-diamond medium white ABCDiatype">' . $displayText . '</div>';
                            $htmlColumn .= '</div>';
                        } elseif ($style === 2) {
                            $htmlColumn .= '<div class="pattern-box-overlay pattern-box-overlay-circle" aria-hidden="true">';
                            $htmlColumn .= '<div class="pattern-box-circle-wrap"><svg class="pattern-box-circle" viewBox="0 0 100 100"><circle cx="50" cy="50" r="47" fill="' . htmlspecialchars($overlayFill, ENT_QUOTES, 'UTF-8') . '" stroke="#000" stroke-width="6"/></svg></div>';
                            $htmlColumn .= '<div class="pattern-box-text medium black ABCDiatype">' . $displayText . '</div>';
                            $htmlColumn .= '</div>';
                        }
                        $htmlColumn .= '</div></div></div>';
                    }

                $htmlColumn .= '</div>';

                if ($hasAnimatedPatterns) {
                    $htmlColumn .= '<style>
                        /* Animation overlay size: override --pattern-overlay-size (default 100%) for both width and height, or set on .pattern-box-wrapper */
                        .pattern-box-wrapper { position: relative; overflow: hidden; cursor: pointer; --pattern-overlay-size: 100%; font-family: "ABC Diatype Arabic" !important;}
                        .pattern-box-inner { position: relative; width: 100%; overflow: hidden; }
                        .pattern-box-svg { display: block; width: 100%; height: auto; vertical-align: top; }
                        .pattern-box-svg svg { display: block; width: 100%; height: auto; }
                        .pattern-box-overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; z-index: 1;font-family: "ABC Diatype Arabic" !important; }
                        .pattern-box-diamond { position: absolute; left: 0; bottom: 0; width: var(--pattern-overlay-size, 100%); height: var(--pattern-overlay-size, 100%); transform-origin: 0 100%; }
                        .pattern-box-overlay-circle .pattern-box-circle-wrap { position: absolute; right: 0; bottom: 0; width: var(--pattern-overlay-size, 200%); height: 0; padding-bottom: var(--pattern-overlay-size, 200%); transform-origin: 100% 100%; box-sizing: content-box; }
                        .pattern-box-circle-wrap svg.pattern-box-circle { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: block; }
                        .pattern-box-text { position: relative; z-index: 2; padding: 1rem; color: #000; font-size: 1rem; line-height: 1.3; text-align: center; opacity: 0; max-width: 90%;font-family: "ABC Diatype Arabic" !important; }
                        .pattern-box-text-diamond { color: #fff; }
                        .pattern-box-text p { margin: 0 0 0.5em; }
                        .pattern-box-text p:last-child { margin-bottom: 0; }
                    </style>';
                    $htmlColumn .= '<script>
                    (function() {
                        function initPatternBoxAnimations() {
                            if (typeof gsap === "undefined") {
                                var s = document.createElement("script");
                                s.src = "https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js";
                                s.onload = initPatternBoxAnimations;
                                document.head.appendChild(s);
                                return;
                            }
                            document.querySelectorAll(".pattern-box-wrapper[data-animation-style=\"1\"]").forEach(function(wrapper) {
                                var overlay = wrapper.querySelector(".pattern-box-overlay-diamond");
                                var shape = wrapper.querySelector(".pattern-box-diamond");
                                var textEl = wrapper.querySelector(".pattern-box-text");
                                var patternSvg = wrapper.querySelector(".pattern-box-svg");
                                if (!overlay || !shape) return;
                                gsap.set(shape, { scale: 0, opacity: 0.8, transformOrigin: "0% 100%" });
                                gsap.set(textEl, { opacity: 0 });
                                wrapper.addEventListener("mouseenter", function() {
                                    gsap.killTweensOf([shape, textEl, patternSvg]);
                                    gsap.to(patternSvg, { opacity: 0, duration: 0.45, ease: "power2.out" });
                                    gsap.to(shape, { scale: 1, opacity: 1, duration: 0.65, ease: "power2.out" });
                                    gsap.to(textEl, { opacity: 1, duration: 0.4, delay: 0.28, ease: "power2.out" });
                                });
                                wrapper.addEventListener("mouseleave", function() {
                                    gsap.killTweensOf([shape, textEl, patternSvg]);
                                    gsap.to(textEl, { opacity: 0, duration: 0.28 });
                                    gsap.to(shape, { scale: 0, opacity: 0.8, duration: 0.5, ease: "power2.in" });
                                    gsap.to(patternSvg, { opacity: 1, duration: 0.5, ease: "power2.out" });
                                });
                            });
                            document.querySelectorAll(".pattern-box-wrapper[data-animation-style=\"2\"]").forEach(function(wrapper) {
                                var overlay = wrapper.querySelector(".pattern-box-overlay-circle");
                                var shape = wrapper.querySelector(".pattern-box-circle-wrap");
                                var textEl = wrapper.querySelector(".pattern-box-text");
                                var patternSvg = wrapper.querySelector(".pattern-box-svg");
                                if (!overlay || !shape) return;
                                gsap.set(shape, { scale: 0, opacity: 0.8, transformOrigin: "100% 100%" });
                                gsap.set(textEl, { opacity: 0 });
                                wrapper.addEventListener("mouseenter", function() {
                                    gsap.killTweensOf([shape, textEl, patternSvg]);
                                    gsap.to(patternSvg, { opacity: 0, duration: 0.45, ease: "power2.out" });
                                    gsap.to(shape, { scale: 1, opacity: 1, duration: 0.65, ease: "power2.out" });
                                    gsap.to(textEl, { opacity: 1, duration: 0.4, delay: 0.28, ease: "power2.out" });
                                });
                                wrapper.addEventListener("mouseleave", function() {
                                    gsap.killTweensOf([shape, textEl, patternSvg]);
                                    gsap.to(textEl, { opacity: 0, duration: 0.28 });
                                    gsap.to(shape, { scale: 0, opacity: 0.8, duration: 0.5, ease: "power2.in" });
                                    gsap.to(patternSvg, { opacity: 1, duration: 0.5, ease: "power2.out" });
                                });
                            });
                        }
                        if (document.readyState === "loading") {
                            document.addEventListener("DOMContentLoaded", initPatternBoxAnimations);
                        } else {
                            initPatternBoxAnimations();
                        }
                    })();
                    </script>';
                }

            $htmlColumn .= '</div>

        </div>';
    }

    return $htmlColumn;
}


##########################################################################################
##########################################################################################
##########################################################################################
##########################################################################################
##########################################################################################
###############################GENERAL FUNCTIONS##########################################


function formatDateLocalized($timestamp)
{
    $arabic_months = [
        'January'   => 'كانون الثاني/يناير',
        'February'  => 'شباط/فبراير',
        'March'     => 'آذار/مارس',
        'April'     => 'نيسان/أبريل',
        'May'       => 'أيار/مايو',
        'June'      => 'حزيران/يونيو',
        'July'      => 'تموز/يوليو',
        'August'    => 'آب/أغسطس',
        'September' => 'أيلول/سبتمبر',
        'October'   => 'تشرين الأول/أكتوبر',
        'November'  => 'تشرين الثاني/نوفمبر',
        'December'  => 'كانون الأول/ديسمبر',
    ];

    $formatted = date('d M Y', $timestamp);

    if (app()->getLocale() != 'en') {
        $month = date('F', $timestamp);
        if (isset($arabic_months[$month])) {
            $formatted = date('d', $timestamp) . ' ' . $arabic_months[$month] . ' ' . date('Y', $timestamp);
        }
    }

    return $formatted;
}


function formatDateLocalizedShort($timestamp)
{
    $arabic_months = [
        'January'   => 'كانون الثاني/يناير',
        'February'  => 'شباط/فبراير',
        'March'     => 'آذار/مارس',
        'April'     => 'نيسان/أبريل',
        'May'       => 'أيار/مايو',
        'June'      => 'حزيران/يونيو',
        'July'      => 'تموز/يوليو',
        'August'    => 'آب/أغسطس',
        'September' => 'أيلول/سبتمبر',
        'October'   => 'تشرين الأول/أكتوبر',
        'November'  => 'تشرين الثاني/نوفمبر',
        'December'  => 'كانون الأول/ديسمبر',
    ];

    if (app()->getLocale() == 'en') {
        return date('d M', $timestamp);
    }

    $month = date('F', $timestamp);
    if (isset($arabic_months[$month])) {
        return date('d', $timestamp) . ' ' . $arabic_months[$month];
    }

    return date('d M', $timestamp);
}


function getEntryTitle($entry)
{
    $isArabic = app()->getLocale() != 'en';
    
    if ($entry->type_id == 1) {
        return $isArabic && !empty($entry->event_title_arabic) ? $entry->event_title_arabic : $entry->event_title;
    } else if ($entry->type_id == 2) {
        return $isArabic && !empty($entry->program_title_arabic) ? $entry->program_title_arabic : $entry->program_title;
    } else if ($entry->type_id == 3) {
        return $isArabic && !empty($entry->project_title_arabic) ? $entry->project_title_arabic : $entry->project_title;
    } else if ($entry->type_id == 4) {
        return $isArabic && !empty($entry->grantee_name_arabic) ? $entry->grantee_name_arabic : $entry->grantee_name;
    } else if ($entry->type_id == 5) {
        return $isArabic && !empty($entry->jury_name_arabic) ? $entry->jury_name_arabic : $entry->jury_name;
    } else if ($entry->type_id == 6) {
        return $isArabic && !empty($entry->resource_title_arabic) ? $entry->resource_title_arabic : $entry->resource_title;
    } else if ($entry->type_id == 7) {
        return $isArabic && !empty($entry->news_title_arabic) ? $entry->news_title_arabic : $entry->news_title;
    } else if ($entry->type_id == 8) {
        return $isArabic && !empty($entry->external_title_arabic) ? $entry->external_title_arabic : $entry->external_title;
    }
}


function getEntryText($entry)
{
    $isArabic = app()->getLocale() != 'en';
    
    if ($entry->type_id == 1) {
        return $isArabic && !empty($entry->event_text_arabic) ? $entry->event_text_arabic : $entry->event_text;
    } else if ($entry->type_id == 2) {
        return $isArabic && !empty($entry->program_text_arabic) ? $entry->program_text_arabic : $entry->program_text;
    } else if ($entry->type_id == 3) {
        return $isArabic && !empty($entry->project_text_arabic) ? $entry->project_text_arabic : $entry->project_text;
    } else if ($entry->type_id == 4) {
        return $isArabic && !empty($entry->grantee_text_arabic) ? $entry->grantee_text_arabic : $entry->grantee_text;
    } else if ($entry->type_id == 5) {
        return $isArabic && !empty($entry->jury_text_arabic) ? $entry->jury_text_arabic : $entry->jury_text;
    } else if ($entry->type_id == 6) {
        return $isArabic && !empty($entry->resource_text_arabic) ? $entry->resource_text_arabic : $entry->resource_text;
    } else if ($entry->type_id == 7) {
        return $isArabic && !empty($entry->news_text_arabic) ? $entry->news_text_arabic : $entry->news_text;
    } else if ($entry->type_id == 8) {
        return $isArabic && !empty($entry->external_text_arabic) ? $entry->external_text_arabic : $entry->external_text;
    }
}


function getEntryLabels($entry)
{
    $labels = [];
    if ($entry->type_id == 1) {

        $labels[] = app()->getLocale() == 'en' ? $entry->eventCategory?->name : $entry->eventCategory?->name_arabic;

        if ($entry->event_start_date != null) {
            $from_to_date = formatDateLocalized(strtotime($entry->event_start_date)); 
            if ($entry->event_end_date != null) {
                $from_to_date .= " - " . formatDateLocalized(strtotime($entry->event_end_date));
            }
            $labels[] = $from_to_date ?? '';
        }
        
        if ($entry->event_start_time != null) {
            $from_to_time = date('H:i', strtotime($entry->event_start_time));
            if ($entry->event_end_time != null) {
                $from_to_time .= " - " . date('H:i', strtotime($entry->event_end_time));
            }
            $labels[] = $from_to_time;
        }

    } else if ($entry->type_id == 2) {
        $current = time();

        $start_timestamp = strtotime($entry->program_start_date);
        $end_timestamp   = strtotime($entry->program_end_date);

        if ($end_timestamp < $current) {
            $labels[] = app()->getLocale() == 'en' ? 'Closed for applications' : 'مغلق للطلبات';
        } else {

            $daysLeft = floor(($end_timestamp - $current) / 86400);

            //only show when program already started
            if ($current >= $start_timestamp && $daysLeft > 0) {
                $labels[] = app()->getLocale() == 'en' ? "Open" : "مفتوح";
                $labels[] = app()->getLocale() == 'en' ? "Days left: " . $daysLeft : "الأيام المتبقية: " . $daysLeft;
            } else {
                $labels[] = app()->getLocale() == 'en' ? "Opens " . date('d M', $start_timestamp) : "يفتح " . formatDateLocalizedShort($start_timestamp);
                $labels[] = app()->getLocale() == 'en' ? "Closes " . date('d M', $end_timestamp) : "يغلق " . formatDateLocalizedShort($end_timestamp);
            }
        }
    } else if ($entry->type_id == 3) {

        // $categories=$entry->projectCategories(json_decode($entry->project_categories_id, true) ?? []);
        // foreach($categories as $category){
        //     $labels[]=$category;
        // }

        if ($entry->project_program_year_id != null) {
            $labels[] = $entry->projectProgram($entry->project_program_year_id);

            $labels[] = $entry->projectProgramYear($entry->project_program_year_id);
        }

        $countries = $entry->projectCountries(json_decode($entry->project_countries_id, true) ?? []);
        foreach ($countries as $country) {
            $labels[] = $country;
        }
    } else if ($entry->type_id == 4) {
        $categories = $entry->granteeCategories(json_decode($entry->grantee_categories_id, true) ?? []);
        foreach ($categories as $category) {
            $labels[] = $category;
        }
        $labels[] = app()->getLocale() == 'en' ? $entry->granteeCountry?->name : $entry->granteeCountry?->name_arabic;
    } else if ($entry->type_id == 5) {
        $labels[] = app()->getLocale() == 'en' ? $entry->juryCountry?->name : $entry->juryCountry?->name_arabic;
    } else if ($entry->type_id == 6) {
        $labels[] = app()->getLocale() == 'en' ? $entry->resourceCategory?->name : $entry->resourceCategory?->name_arabic;
        $labels[] = date('d M Y', strtotime($entry->resource_date));

        $tags =  app()->getLocale() == 'en' ? $entry->resource_tags : $entry->resource_tags_arabic;
        $tags = explode(",", $tags); 
        
        foreach ($tags as $tag) {
            if ($tag) {
                $labels[] = $tag;
            }
        }
    } else if ($entry->type_id == 7) {
        $labels[] = app()->getLocale() == 'en' ? $entry->newsCategory?->name : $entry->newsCategory?->name_arabic;
    } else if ($entry->type_id == 8) {
        $labels[] = app()->getLocale() == 'en' ? $entry->externalCategory?->name : $entry->externalCategory?->name_arabic;
        $labels[] = date('d M Y', strtotime($entry->external_date));
    }


    return $labels;
}


function showEntryLabels($collection_type_id, $labels)
{
    $html = '';

    if ($collection_type_id == 1) {
        if (!empty($labels[0])) {
            $html .= '<div class="label micro black ABCDiatypeMedium">' . htmlspecialchars($labels[0]) . '</div>';
        }

        if (!empty($labels[1])) {
            $html .= '<div class="label micro black rounded ABCDiatypeMedium">' . htmlspecialchars($labels[1]) . '</div>';
        }

        if (!empty($labels[2])) {
            $html .= '<div class="label micro black rounded ABCDiatypeMedium">' . htmlspecialchars($labels[2]) . '</div>';
        }

        if (!empty($labels[3])) {
            $text = $labels[3];
            if (isset($labels[4]) && $labels[4] !== '') {
                $text .= ' - ' . $labels[4];
            }

            $html .= '<div class="label micro black rounded ABCDiatypeMedium">' . htmlspecialchars($text) . '</div>';
        }
    } else {
        foreach ($labels as $key => $label) {
            if (!empty($label)) {
                $roundedClass = $key != 0 ? ' rounded' : '';
                $html .= '<div class="label micro black ABCDiatypeMedium' . $roundedClass . '">' . htmlspecialchars($label) . '</div>';
            }
        }
    }

    $html .= '<div class="clear">&nbsp;</div>';

    return $html;
}


function setCollectionFilters($collection_id, $collection_type_id, $entries_selection, $entries, $entries_program_id='')
{

    $html = '';

    if ($collection_type_id == 1) //Events
    {
        //Get categories
        $event_categories = [];
        foreach ($entries as $entry) {
            if ($entry->eventCategory) {
                // Check if this category ID already exists
                if (!in_array($entry->eventCategory->id, array_column($event_categories, 'id'))) {
                    $event_categories[] = [
                        'id'   => $entry->eventCategory->id,
                        'name' => app()->getLocale() == 'en' ? $entry->eventCategory->name : $entry->eventCategory->name_arabic,
                    ];
                }
            }
        }

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_event_category">
                    <option value="">' . ($isArabic ? 'النوع' : 'Type') . '</option>';
                    foreach ($event_categories as $event_category) {
                        $html .= '<option value="' . $event_category["id"] . '">' . $event_category["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="date" name="from_date" class="filter_event_from_date"  placeholder="' . ($isArabic ? 'من التاريخ' : 'From Date') . '" />
            </div>
            <div class="filter">
                <input type="date" name="to_date" class="filter_event_to_date"  placeholder="' . ($isArabic ? 'إلى التاريخ' : 'To Date') . '" />
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>

            $(document).ready(function(){

                //initiate variables
                var event_category_" . $collection_id . "='';
                var event_from_date_" . $collection_id . "='';
                var event_to_date_" . $collection_id . "='';
                var sort_" . $collection_id . "='';
                
                $('#filter-collection-" . $collection_id . "').click(function () {
                    var parent=$(this).parent().parent();
                    event_category_" . $collection_id . "=$(parent).find('.filter_event_category').val();
                    event_from_date_" . $collection_id . "=$(parent).find('.filter_event_from_date').val();
                    event_to_date_" . $collection_id . "=$(parent).find('.filter_event_to_date').val();
                    var filters = {
                        event_category: event_category_" . $collection_id . ",
                        event_from_date: event_from_date_" . $collection_id . ",
                        event_to_date: event_to_date_" . $collection_id . ",
                        sort: sort_" . $collection_id . ",
                    }; 
                    getFilteredEntries(" . $collection_id . ",filters);
                });

                $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_event_category').val('');
                        $(parent).find('.filter_event_from_date').val('');
                        $(parent).find('.filter_event_to_date').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            event_category: '',
                            event_from_date: '',
                            event_to_date: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                $('#sort-collection-" . $collection_id . "').change(function () {
                    var parent=$(this).parent().parent();
                    sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                    var filters = {
                        event_category: event_category_" . $collection_id . ",
                        event_from_date: event_from_date_" . $collection_id . ",
                        event_to_date: event_to_date_" . $collection_id . ",
                        sort: sort_" . $collection_id . ",
                    }; 
                    getFilteredEntries(" . $collection_id . ",filters);
                });

            });
        </script>";
    } 
    else if ($collection_type_id == 2) // Programs
    {
        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <input type="date" name="start_date" class="filter_program_start_date"  placeholder="' . ($isArabic ? 'تاريخ البداية' : 'Start Date') . '" />
            </div>
            <div class="filter">
                <input type="date" name="end_date" class="filter_program_end_date"  placeholder="' . ($isArabic ? 'تاريخ النهاية' : 'End Date') . '" />
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){

                    //initiate variables
                    var program_start_date_" . $collection_id . "='';
                    var program_end_date_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';
                    
                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        program_start_date_" . $collection_id . "=$(parent).find('.filter_program_start_date').val();
                        program_end_date_" . $collection_id . "=$(parent).find('.filter_program_end_date').val();
                        
                        var filters = {
                            program_start_date: program_start_date_" . $collection_id . ",
                            program_end_date: program_end_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_program_start_date').val('');
                        $(parent).find('.filter_program_end_date').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            program_start_date: '',
                            program_end_date: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            program_start_date: program_start_date_" . $collection_id . ",
                            program_end_date: program_end_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        }; 
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    } 
    else if ($collection_type_id == 3) // Projects
    {
        //Get categories and countries
        $project_categories = [];
        $project_countries = [];
        $project_ids = [];

        foreach ($entries as $entry) {

            $countriesId = json_decode($entry->project_countries_id, true) ?? [];
            foreach ($countriesId as $countryId) {
                if ($countryId && !in_array($countryId, array_column($project_countries, 'id'))) {
                    $project_countries[] = [
                        'id'   => $countryId,
                        'name' => app()->getLocale() == 'en' ? Countries::find($countryId)?->name : Countries::find($countryId)?->name_arabic,
                        
                    ];
                }
            }


            $categoriesId = json_decode($entry->project_categories_id, true) ?? [];
            foreach ($categoriesId as $categoryId) {
                if ($categoryId && !in_array($categoryId, array_column($project_categories, 'id'))) {
                    $project_categories[] = [
                        'id'   => $categoryId,
                        'name' => app()->getLocale() == 'en' ? ProjectCategories::find($categoryId)?->name : ProjectCategories::find($categoryId)?->name_arabic,
                    ];
                }
            }
            $project_ids[] = $entry->id;
        }

        //Get Programs and Years
        $project_programs = [];
        $project_program_years = [];

        $programYears = ProgramYears::whereIn('id', function ($query) use ($project_ids) {
            $query->select('program_year_id')
                ->from('program_year_projects')
                ->whereIn('project_id', $project_ids);
        })->get();

        foreach ($programYears as $programYear) {
            //Set Programs
            $program = $programYear->program;
            if ($program?->id && !in_array($program?->id, array_column($project_programs, 'id'))) {
                $project_programs[] = [
                    'id'   => $program?->id,
                    'name' => app()->getLocale() == 'en' ?  $program?->program_title : $program?->program_title_arabic,
                ];
            }

            //Set Years
            if ($programYear->year && !in_array($programYear->year, array_column($project_program_years, 'name'))) {
                $project_program_years[] = [
                    //'id'   => $programYearId,
                    'id'   => $programYear->id,
                    'name' => $programYear->year,
                ];
            }
        }

        //sort Program Years DESC Order
        usort($project_program_years, function ($a, $b) {
            return (int) $b['name'] <=> (int) $a['name'];
        });

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_project_country">    
                    <option value="">' . ($isArabic ? 'الدولة' : 'Country') . '</option>';
                foreach ($project_countries as $country) {
                    $html .= '<option value=' . $country["id"] . '>' . $country["name"] . '</option>';
                }
                $html .= '</select>
            </div>';
            /*<div class="filter">
                <select class="filterDpd filter_project_category">
                    <option value="">' . ($isArabic ? 'الموضوع' : 'Theme') . '</option>';
                    foreach ($project_categories as $category) {
                        $html .= '<option value="' . $category["id"] . '">' . $category["name"] . '</option>';
                    }
                $html .= '</select>
            </div>*/
            $html .= '<div class="filter">
                <select class="filterDpd filter_project_program_year">
                    <option value="">' . ($isArabic ? 'السنة' : 'Year') . '</option>';
                    foreach ($project_program_years as $project_program_year) {
                        $html .= '<option value="' . $project_program_year["name"] . '">' . $project_program_year["name"] . '</option>';
                    }
                    $html .= '</select>
            </div>
            <div class="filter">
                <select class="filterDpd filter_project_program">
                    <option value="">' . ($isArabic ? 'البرنامج' : 'Program') . '</option>';
                    foreach ($project_programs as $project_program) {
                        $html .= '<option value="' . $project_program["id"] . '">' . $project_program["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){
                    
                    //initiate variables
                    var project_country_" . $collection_id . "='';
                    var project_category_" . $collection_id . "='';
                    var project_program_year_" . $collection_id . "='';
                    var project_program_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';

                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();                        
                        project_country_" . $collection_id . "=$(parent).find('.filter_project_country').val();
                        //project_category_" . $collection_id . "=$(parent).find('.filter_project_category').val();
                        project_program_year_" . $collection_id . "=$(parent).find('.filter_project_program_year').val();
                        project_program_" . $collection_id . "=$(parent).find('.filter_project_program').val();

                        var filters = {
                            project_country: project_country_" . $collection_id . ",
                            //project_category: project_category_" . $collection_id . ",
                            project_program_year: project_program_year_" . $collection_id . ",
                            project_program: project_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_project_country').val('');
                        $(parent).find('.filter_project_category').val('');
                        $(parent).find('.filter_project_program_year').val('');
                        $(parent).find('.filter_project_program').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            project_country: '',
                            project_category: '',
                            project_program_year: '',
                            project_program: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            project_country: project_country_" . $collection_id . ",
                            project_category: project_category_" . $collection_id . ",
                            project_program_year: project_program_year_" . $collection_id . ",
                            project_program: project_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    } 
    else if ($collection_type_id == 4) // Grantees
    {
        //Get categories and countries
        $grantee_categories = [];
        $grantee_countries = [];
        $grantee_ids = [];

        foreach ($entries as $entry) {

            $grantee_ids[] = $entry->id;

            $countryId = $entry->granteeCountry?->id;
            if ($countryId && !in_array($countryId, array_column($grantee_countries, 'id'))) {
                $grantee_countries[] = [
                    'id'   => $countryId,
                    'name' => app()->getLocale() == 'en' ?  $entry->granteeCountry?->name : $entry->granteeCountry?->name_arabic,
                ];
            }

            $categoriesId = json_decode($entry->grantee_categories_id, true) ?? [];

            foreach ($categoriesId as $categoryId) {
                if ($categoryId && !in_array($categoryId, array_column($grantee_categories, 'id'))) {
                    $grantee_categories[] = [
                        'id'   => $categoryId,
                        'name' => app()->getLocale() == 'en' ? GranteeCategories::find($categoryId)?->name : GranteeCategories::find($categoryId)?->name_arabic,
                    ];
                }
            }
        }

        //get all programs years related to these grantees
        $grantee_programs = [];
        $grantee_program_years = [];

        $programYearProjects = ProgramYearProjects::whereIn('project_id', function ($query) use ($grantee_ids) {
            $query->select('project_id')
                ->from('project_grantees')
                ->whereIn('grantee_id', $grantee_ids);
        })->get();

        foreach ($programYearProjects as $programYearProject) {

            //Set Programs
            $program = $programYearProject->programYear->program;
            if ($program?->id && !in_array($program?->id, array_column($grantee_programs, 'id'))) {
                $grantee_programs[] = [
                    'id'   => $program?->id,
                    'name' => app()->getLocale() == 'en' ?  $program?->program_title : $program?->program_title_arabic,
                ];
            }

            if ($entries_program_id !== '') {
                $grantee_programs = array_values(
                    array_filter(
                        $grantee_programs,
                        fn ($program) => (int) $program['id'] === (int) $entries_program_id
                    )
                );
            }
            

            //Set Years
            $programYear = $programYearProject->programYear;
            if ($programYear->year && !in_array($programYear->year, array_column($grantee_program_years, 'name'))) {
                $grantee_program_years[] = [
                    //'id'   => $programYearId,
                    'id'   => $programYear->id,
                    'name' => $programYear->year,
                ];
            }

        }

        //sort Program Years DESC Order
        usort($grantee_program_years, function ($a, $b) {
            return (int) $b['name'] <=> (int) $a['name'];
        });

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_grantee_country">    
                    <option value="">' . ($isArabic ? 'الدولة' : 'Country') . '</option>';
                    foreach ($grantee_countries as $country) {
                        $html .= '<option value="' . $country["id"] . '">' . $country["name"] . '</option>';
                    }
                    $html .= '</select>
            </div>';    
            // <div class="filter">
            //     <select class="filterDpd filter_grantee_category">
            //         <option value="">' . ($isArabic ? 'الموضوع' : 'Theme') . '</option>';
            //         foreach ($grantee_categories as $category) {
            //             $html .= '<option value="' . $category["id"] . '">' . $category["name"] . '</option>';
            //         }
            //     $html .= '</select>
            // </div>
            $html .= '<div class="filter">
                <select class="filterDpd filter_grantee_program_year">
                    <option value="">' . ($isArabic ? 'السنة' : 'Year') . '</option>';
                    foreach ($grantee_program_years as $grantee_program_year) {
                        $html .= '<option value="' . $grantee_program_year["name"] . '">' . $grantee_program_year["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <select class="filterDpd filter_grantee_program">
                    <option value="">' . ($isArabic ? 'البرنامج' : 'Program') . '</option>';
                    foreach ($grantee_programs as $grantee_program) {
                        $html .= '<option value="' . $grantee_program["id"] . '">' . $grantee_program["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>
                        <option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){

                    //initiate variables
                    var grantee_country_" . $collection_id . "='';
                    var grantee_category_" . $collection_id . "='';
                    var grantee_program_year_" . $collection_id . "='';
                    var grantee_program_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';
                    
                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        grantee_country_" . $collection_id . "=$(parent).find('.filter_grantee_country').val();
                        //grantee_category_" . $collection_id . "=$(parent).find('.filter_grantee_category').val();
                        grantee_program_year_" . $collection_id . "=$(parent).find('.filter_grantee_program_year').val();
                        grantee_program_" . $collection_id . "=$(parent).find('.filter_grantee_program').val();
                        
                        var filters = {
                            grantee_country: grantee_country_" . $collection_id . ",
                            grantee_category: grantee_category_" . $collection_id . ",
                            grantee_program_year: grantee_program_year_" . $collection_id . ",
                            grantee_program: grantee_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_grantee_country').val('');
                        //$(parent).find('.filter_grantee_category').val('');
                        $(parent).find('.filter_grantee_program_year').val('');
                        $(parent).find('.filter_grantee_program').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            grantee_country: '',
                            grantee_category: '',
                            grantee_program_year: '',
                            grantee_program: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            grantee_country: grantee_country_" . $collection_id . ",
                            grantee_category: grantee_category_" . $collection_id . ",
                            grantee_program_year: grantee_program_year_" . $collection_id . ",
                            grantee_program: grantee_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        }; 
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    } 
    else if ($collection_type_id == 5) // Jurors
    {
        //Get Countries
        $juror_countries = [];
        $juror_ids = [];
        foreach ($entries as $entry) {

            $countryId = $entry->juryCountry?->id;
            if ($countryId && !in_array($countryId, array_column($juror_countries, 'id'))) {
                $juror_countries[] = [
                    'id'   => $countryId,
                    'name' => app()->getLocale() == 'en' ? $entry->juryCountry?->name : $entry->juryCountry?->name_arabic,
                ];
            }

            //get all jurors ids
            if (!in_array($entry->id, $juror_ids)) {
                $juror_ids[] = $entry->id;
            }
        }

        //Get Programs & Years
        $juror_programs = [];
        $juror_program_years = [];

        $jurorsProgramsYears = ProgramYearJurors::WHEREIN('juror_id', $juror_ids)->get();

        foreach ($jurorsProgramsYears as $jurorProgramYear) {
            //Set Programs
            $programId = $jurorProgramYear->programYear?->program?->id;
            if ($programId && !in_array($programId, array_column($juror_programs, 'id'))) {
                $juror_programs[] = [
                    'id'   => $programId,
                    'name' => app()->getLocale() == 'en' ? $jurorProgramYear->programYear?->program?->program_title : $jurorProgramYear->programYear?->program?->program_title_arabic,
                ];
            }

            if ($entries_program_id !== '') {
                $juror_programs = array_values(
                    array_filter(
                        $juror_programs,
                        fn ($program) => (int) $program['id'] === (int) $entries_program_id
                    )
                );
            }

            //Set Years
            $programYearId = $jurorProgramYear->programYear?->id;
            $programYear = $jurorProgramYear->programYear?->year;

            if ($programYear && !in_array($programYear, array_column($juror_program_years, 'name'))) {
                $juror_program_years[] = [
                    //'id'   => $programYearId,
                    'id'   => $jurorProgramYear->programYear?->year,
                    'name' => $jurorProgramYear->programYear?->year,
                ];
            }
            
        }

        //sort Program Years DESC Order
        usort($juror_program_years, function ($a, $b) {
            return (int) $b['name'] <=> (int) $a['name'];
        });

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_juror_country">    
                    <option value="">' . ($isArabic ? 'الدولة' : 'Country') . '</option>';
                    foreach ($juror_countries as $country) {
                        $html .= '<option value="' . $country["id"] . '">' . $country["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <select class="filterDpd filter_juror_program_year">    
                    <option value="">' . ($isArabic ? 'السنة' : 'Year') . '</option>';
                    foreach ($juror_program_years as $juror_program_year) {
                        $html .= '<option value="' . $juror_program_year["name"] . '">' . $juror_program_year["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <select class="filterDpd filter_juror_program">    
                    <option value="">' . ($isArabic ? 'البرنامج' : 'Program') . '</option>';
                    foreach ($juror_programs as $juror_program) {
                        $html .= '<option value="' . $juror_program["id"] . '">' . $juror_program["name"] . '</option>';
                    }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>
                        <option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){
                    
                    //initiate variables
                    var juror_country_" . $collection_id . "='';
                    var juror_program_year_" . $collection_id . "='';
                    var juror_program_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';

                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        var juror_country_" . $collection_id . "=$(parent).find('.filter_juror_country').val();
                        var juror_program_year_" . $collection_id . "=$(parent).find('.filter_juror_program_year').val();
                        var juror_program_" . $collection_id . "=$(parent).find('.filter_juror_program').val();
                        
                        var filters = {
                            juror_country: juror_country_" . $collection_id . ",
                            juror_program_year: juror_program_year_" . $collection_id . ",
                            juror_program: juror_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        }; 
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_juror_country').val('');
                        $(parent).find('.filter_juror_program_year').val('');
                        $(parent).find('.filter_juror_program').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            juror_country_: '',
                            juror_program_year_: '',
                            juror_program_: '',
                            sort: '',
                        }; 
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            juror_country_: juror_country_" . $collection_id . ",
                            juror_program_year_: juror_program_year_" . $collection_id . ",
                            juror_program_: juror_program_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        }; 
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    } 
    else if ($collection_type_id == 6) //Resources
    {

        //Get categories 
        $resource_categories = [];
        foreach ($entries as $entry) {
            if ($entry->resourceCategory) {
                // Check if this category ID already exists
                if (!in_array($entry->resourceCategory->id, array_column($resource_categories, 'id'))) {
                    $resource_categories[] = [
                        'id'   => $entry->resourceCategory->id,
                        'name' => app()->getLocale() == 'en' ? $entry->resourceCategory->name : $entry->resourceCategory->name_arabic,
                    ];
                }
            }
        }

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_resource_category">
                    <option value="">' . ($isArabic ? 'الفئة' : 'Category') . '</option>';
                foreach ($resource_categories as $category) {
                    $html .= '<option value="' . $category["id"] . '">' . $category["name"] . '</option>';
                }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="date" name="from_date" class="filter_resource_from_date"  placeholder="' . ($isArabic ? 'من التاريخ' : 'From Date') . '" />
            </div>
            <div class="filter">
                <input type="date" name="to_date" class="filter_resource_to_date"  placeholder="' . ($isArabic ? 'إلى التاريخ' : 'To Date') . '" />
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){

                    //initiate variables
                    var resource_category_" . $collection_id . "='';
                    var resource_from_date_" . $collection_id . "='';
                    var resource_to_date_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';
                    
                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        resource_category_" . $collection_id . "=$(parent).find('.filter_resource_category').val();
                        resource_from_date_" . $collection_id . "=$(parent).find('.filter_resource_from_date').val();
                        resource_to_date_" . $collection_id . "=$(parent).find('.filter_resource_to_date').val();
                        var filters = {
                            resource_category: resource_category_" . $collection_id . ",
                            resource_from_date: resource_from_date_" . $collection_id . ",
                            resource_to_date: resource_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_resource_category').val('');
                        $(parent).find('.filter_resource_from_date').val('');
                        $(parent).find('.filter_resource_to_date').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            resource_category: '',
                            resource_from_date: '',
                            resource_to_date: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });
                    
                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            resource_category: resource_category_" . $collection_id . ",
                            resource_from_date: resource_from_date_" . $collection_id . ",
                            resource_to_date: resource_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });
                });
            </script>";
    } 
    else if ($collection_type_id == 7) //News
    {
        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <input type="text" name="tags" class="filter_news_tags"  placeholder="' . ($isArabic ? 'الوسوم' : 'Tags') . '" />
            </div>
            <div class="filter">
                <input type="date" name="from_date" class="filter_news_from_date"  placeholder="' . ($isArabic ? 'من التاريخ' : 'From Date') . '" />
            </div>
            <div class="filter">
                <input type="date" name="to_date" class="filter_news_to_date"  placeholder="' . ($isArabic ? 'إلى التاريخ' : 'To Date') . '" />
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){

                    //initiate variables
                    var news_tags_" . $collection_id . "='';
                    var news_from_date_" . $collection_id . "='';
                    var news_to_date_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';
                    
                    $('#filter-collection-" . $collection_id . "').click(function () {
                        parent=$(this).parent().parent();
                        news_tags_" . $collection_id . "=$(parent).find('.filter_news_tags').val();
                        news_from_date_" . $collection_id . "=$(parent).find('.filter_news_from_date').val();
                        news_to_date_" . $collection_id . "=$(parent).find('.filter_news_to_date').val();
                        
                        var filters = {
                            news_tags: news_tags_" . $collection_id . ",
                            news_from_date: news_from_date_" . $collection_id . ",
                            news_to_date: news_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_news_tags').val('');
                        $(parent).find('.filter_news_from_date').val('');
                        $(parent).find('.filter_news_to_date').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            news_tags: '',
                            news_from_date: '',
                            news_to_date: '',
                            sort: '',
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            news_tags: news_tags_" . $collection_id . ",
                            news_from_date: news_from_date_" . $collection_id . ",
                            news_to_date: news_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    } 
    else if ($collection_type_id == 8) //Externals
    {

        //Get categories 
        $external_categories = [];
        foreach ($entries as $entry) {
            if ($entry->externalCategory) {
                // Check if this category ID already exists
                if (!in_array($entry->externalCategory->id, array_column($external_categories, 'id'))) {
                    $external_categories[] = [
                        'id'   => $entry->externalCategory->id,
                        'name' => app()->getLocale() == 'en' ? $entry->externalCategory->name : $entry->externalCategory->name_arabic,
                    ];
                }
            }
        }

        $isArabic = app()->getLocale() != 'en';
        $html .= '<div class="filters" style="">
            <div class="filter">
                <select class="filterDpd filter_external_category">
                    <option value="">' . ($isArabic ? 'الفئة' : 'Category') . '</option>';
                foreach ($external_categories as $category) {
                    $html .= '<option value="' . $category["id"] . '">' . $category["name"] . '</option>';
                }
                $html .= '</select>
            </div>
            <div class="filter">
                <input type="date" name="from_date" class="filter_external_from_date"  placeholder="' . ($isArabic ? 'من التاريخ' : 'From Date') . '" />
            </div>
            <div class="filter">
                <input type="date" name="to_date" class="filter_external_to_date"  placeholder="' . ($isArabic ? 'إلى التاريخ' : 'To Date') . '" />
            </div>
            <div class="filter">
                <input type="button" class="filterBtn" id="filter-collection-' . $collection_id . '" value="' . ($isArabic ? 'تصفية' : 'Filter') . '" />
            </div>
            <div class="filter">
                <input type="button" class="clearBtn" id="clear-collection-' . $collection_id . '" value="' . ($isArabic ? 'مسح' : 'Clear') . '" />
            </div>';
            if ($entries_selection == 2) {
                $html .= '<div class="sort">
                    <select class="filterDpd sortDpd" id="sort-collection-' . $collection_id . '">
                        <option value="">' . ($isArabic ? 'الترتيب' : 'Sort by') . '</option>
                        <option value="1">' . ($isArabic ? 'الاسم' : 'Name') . '</option>';
                        //<option value="2">' . ($isArabic ? 'الاسم تنازلي' : 'Name DESC') . '</option>
                        //<option value="3">' . ($isArabic ? 'التاريخ تصاعدي' : 'Date ASC') . '</option>
                        $html .= '<option value="4">' . ($isArabic ? 'التاريخ' : 'Date') . '</option>
                    </select>
                </div>';
            }
            $html .= '<div class="clear"></div>
        </div>';

        $html .= "<script>
                $(document).ready(function(){

                    //initiate variables
                    var external_category_" . $collection_id . "='';
                    var external_from_date_" . $collection_id . "='';
                    var external_to_date_" . $collection_id . "='';
                    var sort_" . $collection_id . "='';
                    
                    $('#filter-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        external_category_" . $collection_id . "=$(parent).find('.filter_external_category').val();
                        external_from_date_" . $collection_id . "=$(parent).find('.filter_external_from_date').val();
                        external_to_date_" . $collection_id . "=$(parent).find('.filter_external_to_date').val();
                        var filters = {
                            external_category: external_category_" . $collection_id . ",
                            external_from_date: external_from_date_" . $collection_id . ",
                            external_to_date: external_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };

                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                    $('#clear-collection-" . $collection_id . "').click(function () {
                        var parent=$(this).parent().parent();
                        $(parent).find('.filter_external_category').val('');
                        $(parent).find('.filter_external_from_date').val('');
                        $(parent).find('.filter_external_to_date').val('');
                        $('#sort-collection-" . $collection_id . "').val('');
                        var filters = {
                            external_category: '',
                            external_from_date: '',
                            external_to_date: '',
                            sort: '',
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });


                    $('#sort-collection-" . $collection_id . "').change(function () {
                        var parent=$(this).parent().parent();
                        sort_" . $collection_id . "=$(parent).find('.sortDpd').val();
                        var filters = {
                            external_category: external_category_" . $collection_id . ",
                            external_from_date: external_from_date_" . $collection_id . ",
                            external_to_date: external_to_date_" . $collection_id . ",
                            sort: sort_" . $collection_id . ",
                        };
                        getFilteredEntries(" . $collection_id . ",filters);
                    });

                });
            </script>";
    }

    return $html;
}


function getEntryDetails($collection_type_id, $entry)
{

    $entryDetails = [];
    $isArabic = app()->getLocale() != 'en';

    if ($collection_type_id == 1) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'event', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 2) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'program', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 3) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'project', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 4) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'grantee', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 5) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'juror', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 6) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'resource', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 7) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = route('entry.view', ['entryType' => 'news', 'id' => $entry->id]);
        $entry_target = '';
    } else if ($collection_type_id == 8) {
        $entry_title = getEntryTitle($entry);
        $entry_text = getEntryText($entry);
        $entry_href = $isArabic && !empty($entry->external_link_arabic) ? $entry->external_link_arabic : $entry->external_link;
        $entry_target = '_blank';
    } else if ($collection_type_id == 9) {
        $entry_title = $isArabic && !empty($entry->team_name_arabic) ? $entry->team_name_arabic : $entry->team_name;
        $entry_position = $isArabic && !empty($entry->team_position_arabic) ? $entry->team_position_arabic : $entry->team_position;
        $entry_text = $isArabic && !empty($entry->team_text_arabic) ? $entry->team_text_arabic : $entry->team_text;
        $entry_href = '';
        $entry_target = '';
    } else if ($collection_type_id == 10) {
        $entry_title = $isArabic && !empty($entry->board_name_arabic) ? $entry->board_name_arabic : $entry->board_name;
        $entry_position = $isArabic && !empty($entry->board_position_arabic) ? $entry->board_position_arabic : $entry->board_position;
        $entry_text = $isArabic && !empty($entry->board_text_arabic) ? $entry->board_text_arabic : $entry->board_text;
        $entry_href = '';
        $entry_target = '';
    }

    $entryDetails = ['entry_title' => $entry_title, 'entry_position' => @$entry_position, 'entry_text' => $entry_text, 'entry_href' => $entry_href, 'entry_target' => $entry_target];

    return $entryDetails;
}


function getEntryBtnShape($value, $value_arabic, $shape, $shape_hover, $text_color, $hover_text_color, $bg_color, $hover_bg_color, $size = "", $trigger_selector = null)
{

    if ($shape == "Circle" && $shape_hover == "Diamond") {
        $button = view('frontend.btn-animation.circle-diamond', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
        ])->render();
    } else if ($shape == "Circle" && $shape_hover == "Square") {
        $button = view('frontend.btn-animation.circle-square', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
        ])->render();
    } else if ($shape == "Square" && $shape_hover == "Circle") {
        $button = view('frontend.btn-animation.square-circle', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
        ])->render();
    } else if ($shape == "Square" && $shape_hover == "Diamond") {
        $button = view('frontend.btn-animation.square-diamond', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
            'trigger_selector' => $trigger_selector,
        ])->render();
    } else if ($shape == "Diamond" && $shape_hover == "Circle") {
        $button = view('frontend.btn-animation.diamond-circle', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
        ])->render();
    } else if ($shape == "Diamond" && $shape_hover == "Square") {
        $button = view('frontend.btn-animation.diamond-square', [
            'value' => $value,
            'value_arabic' => $value_arabic,
            'text_color' => $text_color,
            'hover_text_color' => $hover_text_color,
            'bg_color' => $bg_color,
            'hover_bg_color' => $hover_bg_color,
            'size' => $size,
        ])->render();
    }

    return @$button;
}


function getLogoActiveElements()
{

    $logoElements = Logo::ORDERBY('id', 'ASC')->get();

    return $logoElements;
}


function buildEntriesQuery($collection_id = "", $filters = "", $entries_id = [])
{

    $collection = null;
    $custom_entries_id = [];
    $entries = [];

    if (!empty($collection_id)) 
    {
        $collection = Collections::find($collection_id);

        $collection_type_id = $collection->type_id;
        $with_filters = $collection->with_filters;
        $entries_selection = $collection->entries_selection;

        if ($entries_selection == 1) // custom selection
        {
            $custom_entries_id = CollectionEntries::where('collection_id', $collection_id)
                ->orderBy('list_order', 'ASC')
                ->pluck('entry_id')
                ->toArray();
        }

        $entries_number   = $collection->entries_number;
        $show_all_entries   = $collection->show_all_entries;
        $entries_expired  = $collection->entries_with_expired;
        $entries_order    = $collection->entries_order;

        $query = Entries::where(['type_id' => $collection_type_id]);
    } else //Projects page 
    { 
        $query = Entries::where(['type_id' => '3', 'published' => '1'])->WHERENULL('deleted_at');
        $entries_selection = 2;
        $collection_type_id = 3;
        $show_all_entries = 1;
        $entries_expired = '';
        $entries_order = 4;
    }

    if ($entries_selection == 1 && @count($custom_entries_id) > 0) {
        $entries = $query->WHEREIN('id', $custom_entries_id)->orderByRaw(
        'FIELD(id, ' . implode(',', array_map('intval', $custom_entries_id)) . ')'
    );
    } else if ($entries_selection == 2 && @count($entries_id) > 0) {
        $entries = $query->WHEREIN('id', $entries_id);
    }

    ///////////////////////////////////////////////////////////////////////////////////
    // Check Program & Year
    ///////////////////////////////////////////////////////////////////////////////////

    if (!empty($collection)) {
        // When type is project, check program and year
        if ($entries_selection == 2 && $collection_type_id == 3 && ($collection->entries_program_id != null || $collection->entries_program_year_id != null)) {
            if ($collection->entries_program_year_id != null) {
                $entries_program_year_id = $collection->entries_program_year_id;

                $projectIds = ProgramYearProjects::where('program_year_id', $entries_program_year_id)
                    ->pluck('project_id')
                    ->toArray();

                $query->whereIn('id', $projectIds);
            } else if ($collection->entries_program_id != null) {

                //get all program_years
                $program_year_ids = ProgramYears::WHERE('program_id', $collection->entries_program_id)->pluck('id')->toArray();

                $projectIds = ProgramYearProjects::whereIN('program_year_id', $program_year_ids)
                    ->pluck('project_id')
                    ->toArray();

                $query->whereIn('id', $projectIds);
            }
        }

        // When type is grantee, check program and year
        if ($entries_selection == 2 && $collection_type_id == 4 && ($collection->entries_program_id != null || $collection->entries_program_year_id != null)) {
            if ($collection->entries_program_year_id != null) {
                $entries_program_year_id = $collection->entries_program_year_id;

                //get projects
                $projectIds = ProgramYearProjects::where('program_year_id', $entries_program_year_id)
                    ->pluck('project_id')
                    ->toArray();

                //get grantees
                $granteeIds = ProjectGrantees::WHEREIN('project_id', $projectIds)->pluck('grantee_id')
                    ->toArray();

                $query->whereIn('id', $granteeIds);
            } else if ($collection->entries_program_id != null) {

                //get all program_years
                $program_year_ids = ProgramYears::WHERE('program_id', $collection->entries_program_id)->pluck('id')->toArray();

                //get projects
                $projectIds = ProgramYearProjects::whereIN('program_year_id', $program_year_ids)
                    ->pluck('project_id')
                    ->toArray();

                //get grantees
                $granteeIds = ProjectGrantees::WHEREIN('project_id', $projectIds)->pluck('grantee_id')
                    ->toArray();

                $query->whereIn('id', $granteeIds);
            }
        }

        // When type is juror, check program and year
        if ($entries_selection == 2 && $collection_type_id == 5 && ($collection->entries_program_id != null || $collection->entries_program_year_id != null)) {
            if ($collection->entries_program_year_id != null) {
                $entries_program_year_id = $collection->entries_program_year_id;

                $jurorIds = ProgramYearJurors::where('program_year_id', $entries_program_year_id)
                    ->pluck('juror_id')
                    ->toArray();

                $query->whereIn('id', $jurorIds);
            } else if ($collection->entries_program_id != null) {

                //get all program_years
                $program_year_ids = ProgramYears::WHERE('program_id', $collection->entries_program_id)->pluck('id')->toArray();

                $jurorIds = ProgramYearJurors::whereIN('program_year_id', $program_year_ids)
                    ->pluck('juror_id')
                    ->toArray();

                $query->whereIn('id', $jurorIds);
            }
        }
    }

    ///////////////////////////////////////////////////////////////////////////////////
    //Check Filters
    ///////////////////////////////////////////////////////////////////////////////////

    // Events Filtration
    if ($collection_type_id == 1 && $filters != '') {

        $event_category = @$filters["event_category"];
        if ($event_category != '') {
            $query->where('event_category_id', $event_category);
        }

        $event_from_date = @$filters["event_from_date"];
        $event_to_date = @$filters["event_to_date"];

        if ($event_from_date != '' && $event_to_date != '') {
            $query->where('event_start_date', '>=', $event_from_date)
                ->where('event_start_date', '<=', $event_to_date);
        }
        if ($event_from_date != '' && $event_to_date == '') {
            $query->where('event_start_date', '=', $event_from_date);
        }
    }

    // Programs Filtration
    if ($collection_type_id == 2 && $filters != '') {

        $program_start_date = @$filters["program_start_date"];
        $program_end_date = @$filters["program_end_date"];

        if ($program_start_date != '' && $program_end_date != '') {
            $query->where('program_start_date', '>=', $program_start_date)
                ->where('program_end_date', '<=', $program_end_date);
        } else if ($program_start_date != '' && $program_end_date == '') {
            $query->where('program_start_date', '=', $program_start_date);
        } else if ($program_start_date == '' && $program_end_date != '') {
            $query->where('program_end_date', '=', $program_end_date);
        }
    }

    // projects Filtration
    if ($collection_type_id == 3 && $filters != '') {

        //1- filter country
        $project_country = @$filters["project_country"];
        if ($project_country != '') {
            $query->whereJsonContains('project_countries_id', $project_country);
        }

        //2- filter category
        $project_category = @$filters["project_category"];
        if ($project_category != '') {
            $query->whereJsonContains('project_categories_id', $project_category);
        }

        //3- filter program year & program
        $project_program_year = $filters["project_program_year"] ?? null;
        $project_program      = $filters["project_program"] ?? null;

        if (!empty($project_program_year) || !empty($project_program)) {

            $programYearsQuery = ProgramYears::query();

            if (!empty($project_program_year)) {
                $programYearsQuery->where('year', $project_program_year);
            }

            if (!empty($project_program)) {
                $programYearsQuery->where('program_id', $project_program);
            }

            $program_years_ids = $programYearsQuery->pluck('id')->toArray();


            if (!empty($program_years_ids)) {

                $project_ids = ProgramYearProjects::whereIn('program_year_id', $program_years_ids)->pluck('project_id')->toArray();

                if (!empty($project_ids)) {
                    $query->whereIn('id', $project_ids);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }
    }

    // Grantees Filtration
    if ($collection_type_id == 4 && $filters != '') {

        //1- filter country
        $grantee_country = @$filters["grantee_country"];
        if ($grantee_country != '') {
            $query->where('grantee_country_id', $grantee_country);
        }

        //2- filter category
        $grantee_category = @$filters["grantee_category"];
        if ($grantee_category != '') {
            $query->whereJsonContains('grantee_categories_id', $grantee_category);
        }

        //2- filter program year & program
        $grantee_program_year = $filters["grantee_program_year"] ?? null;
        $grantee_program      = $filters["grantee_program"] ?? null;

        if (!empty($grantee_program_year) || !empty($grantee_program)) {

            $programYearsQuery = ProgramYears::query();

            if (!empty($grantee_program_year)) {
                $programYearsQuery->where('year', $grantee_program_year);
            }

            if (!empty($grantee_program)) {
                $programYearsQuery->where('program_id', $grantee_program);
            }

            $program_years_ids = $programYearsQuery->pluck('id')->toArray();

            if (!empty($program_years_ids)) {

                $program_year_project_ids = ProgramYearProjects::whereIn('program_year_id', $program_years_ids)->pluck('project_id')->toArray();

                $grantee_ids = ProjectGrantees::whereIn('project_id', $program_year_project_ids)->pluck('grantee_id')->toArray();

                if (!empty($grantee_ids)) {
                    $query->whereIn('id', $grantee_ids);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }
    }

    // Jurors Filtration
    if ($collection_type_id == 5 && $filters != '') {

        //1- filter country
        $juror_country = @$filters["juror_country"];
        if ($juror_country != '') {
            $query->where('jury_country_id', $juror_country);
        }
        
        //2- filter program year & program
        $juror_program_year = $filters["juror_program_year"] ?? null;
        $juror_program      = $filters["juror_program"] ?? null;

        if (!empty($juror_program_year) || !empty($juror_program)) {

            $programYearsQuery = ProgramYears::query();

            if (!empty($juror_program_year)) {
                $programYearsQuery->where('year', $juror_program_year);
            }

            if (!empty($juror_program)) {
                $programYearsQuery->where('program_id', $juror_program);
            }

            $program_years_ids = $programYearsQuery->pluck('id')->toArray();

            if (!empty($program_years_ids)) {
                $program_year_jurors_ids = ProgramYearJurors::whereIn('program_year_id', $program_years_ids)
                    ->pluck('juror_id')
                    ->toArray();

                if (!empty($program_year_jurors_ids)) {
                    $query->whereIn('id', $program_year_jurors_ids);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }
    }

    // Resources Filtration
    if ($collection_type_id == 6 && $filters != '') {

        $resource_category = @$filters["resource_category"];
        $resource_from_date = @$filters["resource_from_date"];
        $resource_to_date = @$filters["resource_to_date"];

        if (!empty($resource_category)) {
            $query->where('resource_category_id', $resource_category);
        }

        if ($resource_from_date != '' && $resource_to_date != '') {
            $query->where('resource_date', '>=', $resource_from_date)
                ->where('resource_date', '<=', $resource_to_date);
        } else if ($resource_from_date != '' && $resource_to_date == '') {
            $query->where('resource_date', '=', $resource_from_date);
        } else if ($resource_from_date == '' && $resource_to_date != '') {
            $query->where('resource_date', '=', $resource_to_date);
        }
    }

    // News Filtration
    if ($collection_type_id == 7 && $filters != '') {

        $news_tags = @$filters["news_tags"];
        $news_from_date = @$filters["news_from_date"];
        $news_to_date = @$filters["news_to_date"];

        if ($news_tags != '') {
            $query->where('news_tags', 'LIKE', '%' . $news_tags . '%')->orwhere('news_tags_arabic', 'LIKE', '%' . $news_tags . '%');
        }

        if ($news_from_date != '' && $news_to_date != '') {
            $query->where('news_date', '>=', $news_from_date)
                ->where('news_date', '<=', $news_to_date);
        } else if ($news_from_date != '' && $news_to_date == '') {
            $query->where('news_date', '=', $news_from_date);
        } else if ($news_from_date == '' && $news_to_date != '') {
            $query->where('news_date', '=', $news_to_date);
        }
    }

    // Externals Filtration
    if ($collection_type_id == 8 && $filters != '') {

        $external_category = @$filters["external_category"];
        $external_from_date = @$filters["external_from_date"];
        $external_to_date = @$filters["external_to_date"];

        if (!empty($external_category)) {
            $query->where('external_category_id', $external_category);
        }

        if ($external_from_date != '' && $external_to_date != '') {
            $query->where('external_date', '>=', $external_from_date)
                ->where('external_date', '<=', $external_to_date);
        } else if ($external_from_date != '' && $external_to_date == '') {
            $query->where('external_date', '=', $external_from_date);
        } else if ($external_from_date == '' && $external_to_date != '') {
            $query->where('external_date', '=', $external_to_date);
        }
    }

    if( $entries_selection == 2 ) {
        $query->where('published', '1')->whereNull('deleted_at');
    }
    

    ///////////////////////////////////////////////////////////////////////////////////
    // Check Expired
    ///////////////////////////////////////////////////////////////////////////////////

    /*if ($entries_selection == 2 && $collection_type_id == 1 && $entries_expired == 1) {
        $query->where('event_start_date', '>=', date('Y-m-d'));
    }
    else if ($entries_selection == 2 && $collection_type_id == 2 && $entries_expired == 1) {
        $query->where('program_start_date', '>=', date('Y-m-d'));
    }
    else if ($entries_selection == 2 && $collection_type_id == 6 && $entries_expired == 1) {
        $query->where('resource_date', '>=', date('Y-m-d'));
    }
    else if ($entries_selection == 2 && $collection_type_id == 7 && $entries_expired == 1) {
        $query->where('news_date', '>=', date('Y-m-d'));
    }
    else if ($entries_selection == 2 && $collection_type_id == 8 && $entries_expired == 1) {
        $query->where('external_date', '>=', date('Y-m-d'));
    }*/

    ///////////////////////////////////////////////////////////////////////////////////
    // Check Sort Order 
    ///////////////////////////////////////////////////////////////////////////////////

    $sort = '';
    if (!empty($filters)) {
        $sort = @$filters["sort"];
    }

    if (!empty($sort)) {

        //Events Sort
        if ($collection_type_id == 1 && $sort == 1) //event name asc
        {
            $query->orderBy('event_title', 'asc');
        } else if ($collection_type_id == 1 && $sort == 2)  //event name desc
        {
            $query->orderBy('event_title', 'desc');
        } else if ($collection_type_id == 1 && $sort == 3) //date asc
        {
            $query->orderBy('event_start_date', 'asc');
        } else if ($collection_type_id == 1 && $sort == 4) //date desc
        {
            $query->orderBy('event_start_date', 'desc');
        }

        //Programs Sort
        if ($collection_type_id == 2 && $sort == 1) //event name asc
        {
            $query->orderBy('program_title', 'asc');
        } else if ($collection_type_id == 2 && $sort == 2)  //event name desc
        {
            $query->orderBy('program_title', 'desc');
        } else if ($collection_type_id == 2 && $sort == 3) //date asc
        {
            $query->orderBy('program_start_date', 'asc');
        } else if ($collection_type_id == 2 && $sort == 4) //date desc
        {
            $query->orderBy('program_start_date', 'desc');
        }

        //Projects Sort
        if ($collection_type_id == 3 && $sort == 1) //event name asc
        {
            $query->orderBy('project_title', 'asc');
        } else if ($collection_type_id == 3 && $sort == 2)  //event name desc
        {
            $query->orderBy('project_title', 'desc');
        }
        else if ($collection_type_id == 3 && $sort == 3)  //progray year asc
        {
            //$query->orderBy('id', 'asc');
            $query->orderBy(
            \App\Models\ProgramYearProjects::select('program_years.year')
                ->join('program_years', 'program_years.id', '=', 'program_year_projects.program_year_id')
                ->whereColumn('program_year_projects.id', 'entries.project_program_year_id')
                ->limit(1),
            'asc');
            
        }
        else if ($collection_type_id == 3 && $sort == 4)  //program year desc
        {
            // $query->orderBy('id', 'desc');
            $query->orderBy(
            \App\Models\ProgramYearProjects::select('program_years.year')
                ->join('program_years', 'program_years.id', '=', 'program_year_projects.program_year_id')
                ->whereColumn('program_year_projects.id', 'entries.project_program_year_id')
                ->limit(1),
            'desc');
        }

        //Grantees Sort
        if ($collection_type_id == 4 && $sort == 1) //event name asc
        {
            $query->orderBy('grantee_name', 'asc');
        } else if ($collection_type_id == 4 && $sort == 2)  //event name desc
        {
            $query->orderBy('grantee_name', 'desc');
        }

        //juror Sort
        if ($collection_type_id == 5 && $sort == 1) //event name asc
        {
            $query->orderBy('jury_name', 'asc');
        } else if ($collection_type_id == 5 && $sort == 2)  //event name desc
        {
            $query->orderBy('jury_name', 'desc');
        }

        //resource Sort
        if ($collection_type_id == 6 && $sort == 1) //news name asc
        {
            $query->orderBy('resource_title', 'asc');
        } else if ($collection_type_id == 6 && $sort == 2)  //news name desc
        {
            $query->orderBy('resource_title', 'desc');
        } else if ($collection_type_id == 6 && $sort == 3) //date asc
        {
            $query->orderBy('resource_date', 'asc');
        } else if ($collection_type_id == 6 && $sort == 4) //date desc
        {
            $query->orderBy('resource_date', 'desc');
        }

        //news Sort
        if ($collection_type_id == 7 && $sort == 1) //news name asc
        {
            $query->orderBy('news_title', 'asc');
        } else if ($collection_type_id == 7 && $sort == 2)  //news name desc
        {
            $query->orderBy('news_title', 'desc');
        } else if ($collection_type_id == 7 && $sort == 3) //date asc
        {
            $query->orderBy('news_date', 'asc');
        } else if ($collection_type_id == 7 && $sort == 4) //date desc
        {
            $query->orderBy('news_date', 'desc');
        }

        //Externals Sort
        if ($collection_type_id == 8 && $sort == 1) //news name asc
        {
            $query->orderBy('external_title', 'asc');
        } else if ($collection_type_id == 8 && $sort == 2)  //news name desc
        {
            $query->orderBy('external_title', 'desc');
        } else if ($collection_type_id == 8 && $sort == 3) //date asc
        {
            $query->orderBy('external_date', 'asc');
        } else if ($collection_type_id == 8 && $sort == 4) //date desc
        {
            $query->orderBy('external_date', 'desc');
        }
    } 
    else {                
        if ($entries_order == 1) //event name asc
        {
            if ($collection_type_id == 1) {
                $query->orderBy('event_title', 'asc');
            }
            if ($collection_type_id == 2) {
                $query->orderBy('program_title', 'asc');
            }
            if ($collection_type_id == 3) {
                $query->orderBy('project_title', 'asc');
            }
            if ($collection_type_id == 4) {
                $query->orderBy('grantee_name', 'asc');
            }
            if ($collection_type_id == 5) {
                $query->orderBy('jury_name', 'asc');
            }
            if ($collection_type_id == 6) {
                $query->orderBy('resource_title', 'asc');
            }
            if ($collection_type_id == 7) {
                $query->orderBy('news_title', 'asc');
            }
            if ($collection_type_id == 8) {
                $query->orderBy('external_title', 'asc');
            }
            if ($collection_type_id == 9) {
                $query->orderBy('team_name', 'asc');
            }
            if ($collection_type_id == 10) {
                $query->orderBy('board_name', 'asc');
            }
        } else if ($entries_order == 2)  //event name desc
        {
            if ($collection_type_id == 1) {
                $query->orderBy('event_title', 'desc');
            }
            if ($collection_type_id == 2) {
                $query->orderBy('program_title', 'desc');
            }
            if ($collection_type_id == 3) {
                $query->orderBy('project_title', 'desc');
            }
            if ($collection_type_id == 4) {
                $query->orderBy('grantee_name', 'desc');
            }
            if ($collection_type_id == 5) {
                $query->orderBy('jury_name', 'desc');
            }
            if ($collection_type_id == 6) {
                $query->orderBy('resource_title', 'desc');
            }
            if ($collection_type_id == 7) {
                $query->orderBy('news_title', 'desc');
            }
            if ($collection_type_id == 8) {
                $query->orderBy('external_title', 'desc');
            }
            if ($collection_type_id == 9) {
                $query->orderBy('team_name', 'desc');
            }
            if ($collection_type_id == 10) {
                $query->orderBy('board_name', 'desc');
            }
        } else if ($entries_order == 3) //date asc
        {
            if ($collection_type_id == 1) {
                $query->orderBy('event_start_date', 'asc');
            }
            if ($collection_type_id == 2) {
                $query->orderBy('program_start_date', 'asc');
            }
            if ($collection_type_id == 3) {
                // $query->orderBy('id', 'asc');
                $query->orderBy(
                    \App\Models\ProgramYearProjects::select('program_years.year')
                        ->join('program_years', 'program_years.id', '=', 'program_year_projects.program_year_id')
                        ->whereColumn('program_year_projects.id', 'entries.project_program_year_id')
                        ->limit(1),
                    'asc');
            }
            if ($collection_type_id == 6) {
                $query->orderBy('resource_date', 'asc');
            }
            if ($collection_type_id == 7) {
                $query->orderBy('news_date', 'asc');
            }
            if ($collection_type_id == 8) {
                $query->orderBy('external_date', 'asc');
            }
        } else if ($entries_order == 4) //date desc
        {
            if ($collection_type_id == 1) {
                $query->orderBy('event_start_date', 'desc');
            }
            if ($collection_type_id == 2) {
                $query->orderBy('program_start_date', 'desc');
            }
            if ($collection_type_id == 3) {
                $query->orderBy(
                    \App\Models\ProgramYearProjects::select('program_years.year')
                        ->join('program_years', 'program_years.id', '=', 'program_year_projects.program_year_id')
                        ->whereColumn('program_year_projects.id', 'entries.project_program_year_id')
                        ->limit(1),
                    'desc');
            }
            if ($collection_type_id == 4) {
                $query->orderBy(
                    \App\Models\ProjectGrantees::select('program_years.year')
                        ->join('entries as projects', 'projects.id', '=', 'project_grantees.project_id')
                        ->join('program_year_projects', 'program_year_projects.id', '=', 'projects.project_program_year_id')
                        ->join('program_years', 'program_years.id', '=', 'program_year_projects.program_year_id')
                        ->whereColumn('project_grantees.grantee_id', 'entries.id')
                        ->limit(1),
                    'desc');
            }
            if ($collection_type_id == 5) {
                $query->orderBy(
                    \App\Models\ProgramYearJurors::select('program_years.year')
                        ->join('program_years', 'program_years.id', '=', 'program_year_jurors.program_year_id')
                        ->whereColumn('program_year_jurors.juror_id', 'entries.id')
                        ->limit(1),
                    'desc');
            }
            if ($collection_type_id == 6) {
                $query->orderBy('resource_date', 'desc');
            }
            if ($collection_type_id == 7) {
                $query->orderBy('news_date', 'desc');
            }
            if ($collection_type_id == 8) {
                $query->orderBy('external_date', 'desc');
            }
        }
    }

    // Limit & get results
    if ($entries_selection == 2 && $show_all_entries == 0) 
    {
        $entries = $query->limit($entries_number)->get();
        return $entries;
    }else if (!empty($filters) && !empty($filters['page']))  // case of projects with pagination
    { 
        // total before pagination
        $totalEntries = (clone $query)->count();

        // all ids before pagination
        $totalEntriesIds = (clone $query)->pluck('id');

        $page = max((int)($filters['page'] ?? 1), 1);
        $perPage = 12;
        $offset = ($page - 1) * $perPage;
        $entries = $query->offset($offset)->limit($perPage)->get();

        return [
            'totalEntriesIds'=>$totalEntriesIds,
            'totalEntries'=>$totalEntries,
            'entries' => $entries,
        ];
    }else 
    {
        $entries = $query->get();
        return $entries;
    }
}


function getMenuPages(){

    $pages=Pages::WHERE(['in_menu'=>'1','published'=>'1'])->orderby('list_order','asc')->get();
    return $pages;

}


function getFooter(){

    $footer=Footer::all()->first();
    return $footer;

}

