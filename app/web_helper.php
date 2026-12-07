<?php

if (!function_exists('str_slug')) {
    /**
     * Backward-compatible wrapper for the legacy Laravel str_slug() helper,
     * which was removed in Laravel 6+.
     */
    function str_slug($title, $separator = '-', $language = 'en') {
        return \Illuminate\Support\Str::slug($title, $separator, $language);
    }
}

if (!function_exists('price_format')) {
    function price_format($number = 0) {
        $result = number_format($number,0,',','.');
        return $result;
    }
}

if (!function_exists('date_indo')) {
    function date_indo($data,$format=""){
        if(empty($data))
            return '-';

        if(substr($data,0,10)=="0000-00-00"){
            $newDate = "-";
        }
        else{
            $newDate = "";
            $arrMonth = arrMonths("id");
            $day = substr($data,8,2);
            $month = $arrMonth[substr($data,5,2)-1];
            $year = substr($data,0,4);
            $hour = substr($data,11,2);
            $minute= substr($data,14,2);
            $second = substr($data,17,2);

            $newDate = $day." ".substr($month,0,3)." ".$year;
            if($format=="dd FF YYYY"){
                $newDate = $day." ".$month." ".$year;
            }
            elseif($format=="FF YYYY"){
                $newDate = $month." ".$year;
            }
            elseif($format=="datetime"){
                $newDate = $day." ".substr($month,0,3)." ".$year." ".$hour.":".$minute.":".$second;
            }
        }
        return $newDate;
    }
}

if (!function_exists('arrMonths')) {
    function arrMonths($opt = "")
    {
        if ($opt == "") {
            $arrMonths = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
        } else if ($opt == "id") {
            $arrMonths = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
        } else if ($opt == "shortId") {
            $arrMonths = array("Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agus", "Sep", "Okt", "Nov", "Des");
        }elseif ($opt=='simple') {
            $arrMonths = array("Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Ags", "Sep", "Oct", "Nov", "Dec");
        }
        return $arrMonths;
    }
}

if (!function_exists('dateToWeek')) {
    function dateToWeek($qDate){
        $dt = strtotime($qDate);
        $day  = date('j',$dt);
        $month = date('m',$dt);
        $year = date('Y',$dt);
        $totalDays = date('t',$dt);
        $weekCnt = 1;
        $retWeek = 0;
        for($i=1;$i<=$totalDays;$i++) {
            $curDay = date("N", mktime(0,0,0,$month,$i,$year));
            if($curDay==7) {
                if($i==$day) {
                    $retWeek = $weekCnt+1;
                }
                $weekCnt++;
            } else {
                if($i==$day) {
                    $retWeek = $weekCnt;
                }
            }
        }
        return $retWeek;
    }
}
