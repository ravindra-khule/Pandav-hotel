<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<style type="text/css">	
.boxnew {position: relative;width: 100%;text-align: center;top:0px;}
.innerbebox {overflow: -webkit-paged-x;}
.resboxnew
{font-size: 14px !important;border: none;text-align: center;background:#507161 ;width: initial;display: inline-block;bottom: 170px;z-index: 111;padding: 0px 0px;margin: 0 auto;} 
.resboxnew br {display:none;}
.daterangepicker .calendar-table th, .daterangepicker .calendar-table td { padding: 0px !important;  }
.ui-datepicker .ui-datepicker-title select {    padding: 4px !important;}
@media only screen and (max-width: 1024px) {
.boxnew{position:static;bottom:0;width:100%;}
}
@media only screen and (max-width: 941px) { 
  .resboxnew p  { width:48%;}
  .resboxnew input[type="text"] { width:100%;}
  a#bb_resBtn{ width:100%;}
  .resboxnew select{ width:100%;}
  }
@media only screen and (max-width: 767px) { .gdlr-core-hide-in-mobile, .gdlr-core-hide-in-tablet-mobile { display:block; } .checkform{ padding:0px;}  }
@media only screen and (max-width: 552px) {   .resboxnew p  { width:100%;}  .gdlr-core-hide-in-tablet-mobile .gdlr-core-pbf-background-wrap { background:#212120;}  }
.crsbookingbox
{display: flex;margin: 0 auto;padding: 0px 8px 7px 8px;flex-wrap: wrap;font-size: 13px;justify-content: center;align-items: flex-end;font-size: 14px; box-sizing:border-box;} 
.crsproperty
{flex:0 0 20%;margin: 7px 0px;min-width: 256px;     text-align:left;    }
.crsbookingbox label
{ padding: 0px 0px 7px 0px; line-height: inherit; margin: 0px 0px 0px 0px; width: 100%; display: block; color:#fff; text-align: left;    }
.ctrl-item 
{ display: flex;}
input[type="text"].be-input 
{ width: 100%;padding:10px;background: #fff;margin: 0px;min-height: 41px;border:1px solid #ccc;-webkit-box-sizing: border-box; /* Safari/Chrome, other WebKit */-moz-box-sizing: border-box;    /* Firefox, other Gecko */box-sizing: border-box; color:#303030;    }
.crsproperty p {     padding: 0;    margin: 0; }
.crsdate 
{ display: flex;margin: 7px;}
.crsdate div {width: 120px;} 
#checkIn, #checkOut{flex: 1;display: block;width: 100%;min-height: 41px;background: #fff;text-align: left;border: 1px solid #ccc;padding: 10px 10px;-webkit-box-sizing: border-box; /* Safari/Chrome, other WebKit */-moz-box-sizing: border-box;    /* Firefox, other Gecko */box-sizing: border-box; margin: 0px;color:#303030;}   
.crscheckIn {margin: 0px 9px 0px 0px;}
.crsbtn {flex: 0 0 auto;margin: 0px 0px 7px 0px;}
.crssearchbtn  
{line-height: initial;padding: 12px 10px;height: auto;width: 100%;display: block;background: #000000 ;border: 1px solid #000000 ;color:#fff;font-weight: bold;cursor: pointer;-webkit-box-sizing: border-box; /* Safari/Chrome, other WebKit */-moz-box-sizing: border-box;    /* Firefox, other Gecko */box-sizing: border-box; min-height: 41px; }
.crssearchbtn:hover
{ background: #303030;border: 1px solid #303030;}
    .dropdown{position: relative }
      
    .dropdown .ctrl-item{cursor: pointer;}
    .dropdown .caret{position: absolute;z-index: 1;right: 12px;top: calc(50% - 2px);color: currentColor; pointer-events: none;}
    .dropdown-box{background: #fff;color: #212529;border-radius: 3px;position: absolute;z-index: 10;box-shadow: 0px 4px 12px 0px rgba(66, 71, 79, 0.3);top: 100%;left:0;margin-top:10px;display:none}
    .dropdown-box:after{position: absolute;display: block;content: "";border:7px solid transparent;border-bottom-color: #fff;left: 40px;top: -14px;-webkit-filter:drop-shadow(0 -1px 1px #0606061c);filter:drop-shadow(0 -1px 1px #0606061c)}
    .dd-right .dropdown-box{left: auto;right: 0}
    .dd-right .dropdown-box:after{left: auto;right: 40px}
    .dropdown-box.destinationList {     height: auto;}
    .dd-list{min-width: 160px; height: auto; padding: 5px 0;text-align: left;list-style: none;max-height:80vh;overflow-y:auto;margin:0; overflow-x:hidden;}
    .dd-list>li a{display: block; font-size:14px; padding:0.5rem 1rem;;clear: both;font-weight: 400;color: inherit;white-space: nowrap;cursor: pointer; text-decoration: none;}
    .dd-list>li a:hover{background: #f0f3f6;color: #096ed6;text-decoration: none}
    .dd-list>li.langselected a{color: #096ed6;font-weight: bold;cursor: default;background: #f0f3f6;}
    .dd-list .sub-title {font-weight: bold;text-transform: uppercase;padding:0.75rem 1rem 0.25rem;margin-top: 3px}
    .crsbookingbox .itmsuggest.lvl1 {   font-weight: bold;}
    .caret{display:block;position:absolute;right:1rem;top:calc(50% - 2px);width:0;height:0;content:"";border:.3em solid transparent;pointer-events:none;opacity: 0.8;z-index:1}
    .caret.down{border-bottom:0;border-top-color:currentColor}
    .dropdown .caret{position: absolute;z-index: 1;right: 12px;top: calc(50% - 2px);color: currentColor; pointer-events: none;}
    .clearSelection {  position: absolute;    right: 12px;    top: 50%;    transform: translateY(-50%);    background: #f0f3f6;    color: #212529;    width: 20px;    line-height: 20px;    font-size: 10px;    border-radius: 50%;    text-align: center;    font-weight: bold;
      }
    .clearSelection{position: absolute;right: 12px;top: 50%;transform: translateY(-50%);background: #f0f3f6;color: #212529;width: 20px;line-height: 20px;font-size: 10px;border-radius:50%;text-align: center; font-style: normal;}
    .closebtnx:after{
    display: inline-block;
    content: "\00d7"; /* This will render the 'X' */
    font-size: 13px;
    }
  .daterangepicker .calendar-table th, .daterangepicker .calendar-table td{ border:4px solid #fff !important; padding: 7px 8px; }
  .daterangepicker td.active{ background: #000000  !important; }
  .daterangepicker td.active, .daterangepicker td.active:hover { border: 4px solid #ffff !important; }
  .daterangepicker .calendar-table th{background:white; font-weight: bold;}
      
      @media only screen and (max-width: 1080px)
    { .boxnew { position: static; margin-top: 30px;          }         }


    @media only screen and (max-width: 733px)
    {
      .crsproperty
      {
      flex: 1 1 100%;
      min-width: initial;
      }
      input[type="text"].be-input
      {
      width: auto;
      display: block;
      flex: auto;
      }
      .crsdate
      {
        flex: 1 1 100%;
        margin: 7px 0px 7px 0px;
      }
      .crsdate div
      {
      width: auto;
      flex: auto;
      }
      #checkIn, #checkOut 
      {
       flex:1 1 100%;
      }
      .crsbtn {
         flex:1;
           width: 100%;
           margin: 10px 0px 0px 0px;
      }
    }
  @media (max-width: 991px)
    {
      .crsdate {
    display: inline-block;
    margin: 0 0 15px;
}
      .crsproperty{
        display: block;
      }
      .crsbookingbox{
        display: inline-block;
        width:100%;
      }
      .crsdate div {
    width: 48%;
            margin-bottom: 15px;
    display: inline-block;
}
  }
@media (max-width: 500px){
	.dropdown-box.destinationList {    height: auto;    width: 100%;}
 .crsdate div {    width: 100%;	}	
	.dd-list>li a { white-space: normal; line-height: 19px;}
}
</style>

<div id="cusform" class="checkform">
<div class="boxnew">
<div class="resboxnew">
<form action="https://live.ipms247.com/booking/chain-pandavhotels-be" target="_blank" method="post">
<div class="crsbookingbox">
<div class="crsproperty">
<label class="rezlabel">Property</label><p></p>
<div class="dropdown">
<div class="ctrl-item fz14"><input type="hidden" id="destination" name="destination" value=""><br>
<input type="text" class="control be-input managedestination" readonly placeholder="Select Destination" id="sel_destiny" name="sel_destiny" option="" value=""><br>
<i class="caret down destidown"></i><br>
<i class="clearSelection" style="display: none"><i class="closebtnx"></i></i></div>
<div class="dropdown-box destinationList">
	<ul class="dd-list destin-wrap">
  <li>
    <a class="lvl1 itmsuggest heading readonly" value="">Madhai</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="43112">GOURISSA MANAGEXC</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="43191">Lehar sa</a>
  </li>
  <li>
    <a class="lvl1 itmsuggest heading readonly" value="">Pachmarhi</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="42677">Hotel Pandav Green</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="42675">Hotel Pandav Residency</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="37938">Pandav Inn</a>
  </li>
  <li>
    <a href="javascript:void(0);" class="lvl2 itmsuggest" value="20058">Pandav Retreat</a>
  </li>
</ul>
</div>
</div>
</div>
<div class="crsdate src-dates">
<div style="margin:0;width:0;"><input type="hidden" id="dateformat" name="dateformat" value="DD-MM-YYYY"></div>
<div class="crscheckIn"><label>Check In</label><input id="checkIn" name="checkIn" readonly type="text" placeholder="MM-DD-YYYY"></div>
<div class="crscheckOut"><label>Check Out</label><br>
<input id="checkOut" name="checkOut" readonly type="text" placeholder="MM-DD-YYYY"></div>
</div>
<div class="crsbtn"><button type="submit" class="site-button">BOOK NOW</button></div>
</div>
</form>
</div>
</div>
</div>




<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
         
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script type="text/javascript" src="https://live.ipms247.com/booking/templates/hotelchain/js/datepickerlocale.js"></script>
<script type="text/javascript">
	
	//jQuery(function() {
         //KK 123
        
        var languagecode ="en";
        var timezone ="Asia/Kolkata";
        var datesetting = "DD-MM-YYYY"; 
        var currentDate = moment().format(datesetting);
		var tomorrow  = moment().add(1,'days').format(datesetting);
        var diff_co_date;
		jQuery('#dateformat').val(datesetting);
		
	
		jQuery('.src-dates #checkIn').daterangepicker({
			timeZone : timezone,
			singleDatePicker: true,
			autoApply: true,
			locale:{format:datesetting,
			daysOfWeek:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].daysOfWeek:''),
			monthNames:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].monthNames:''),
			},
			minDate: currentDate,
			opens: 'right'
			
		}, function(start, end, label) {
	
			var diff_co_date = moment(jQuery('.src-dates #checkOut').val(), datesetting).format('YYYY-MM-DD');
			var diff = (new Date(diff_co_date) - new Date(start.format('YYYY-MM-DD')));
			
			if(diff > 0)
			{
				jQuery('.src-dates #checkIn').data('daterangepicker').setStartDate(start.format(datesetting));
				jQuery('.src-dates #checkIn').data('daterangepicker').setEndDate(start.format(datesetting));
			}
			else
			{
				var startdate = start.format(datesetting);
				var new_date = moment(startdate, datesetting).add(1, 'd');
				var date = new_date.format('DD') + '-' + new_date.format('MM') + '-' + new_date.format('YYYY');
				var diffformet = moment(date, 'DD-MM-YYYY').format('YYYY-MM-DD');
				var diff = (new Date(diffformet) - new Date(start.format('YYYY-MM-DD')));
				jQuery('.src-dates #checkIn').data('daterangepicker').setStartDate(start.format(datesetting));
				jQuery('.src-dates #checkIn').data('daterangepicker').setEndDate(start.format(datesetting));
				jQuery('.src-dates #checkOut').data('daterangepicker').setStartDate(moment(date, 'DD-MM-YYYY').format(datesetting));
				jQuery('.src-dates #checkOut').data('daterangepicker').setEndDate(moment(date, 'DD-MM-YYYY').format(datesetting));
			}
			jQuery('.cnt-nights').html(diff/1000/60/60/24);
		});
		
		var tomorrow  = moment().add(1,'days').format(datesetting);

		jQuery('.src-dates #checkOut').daterangepicker({
			timeZone : timezone,
			singleDatePicker: true,
			autoApply: true,
			locale:{format:datesetting,
			daysOfWeek:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].daysOfWeek:''),
			monthNames:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].monthNames:''),
			},
			minDate: tomorrow,
			opens: 'left'
		}, function(start, end, label) {
			
			var diff_ci_date = moment(jQuery('.src-dates #checkIn').val(), datesetting).format('YYYY-MM-DD');
			var diff = (new Date(start.format('YYYY-MM-DD')) - new Date(diff_ci_date));
			
			if(diff > 0)
			{
				jQuery('.src-dates #checkOut').data('daterangepicker').setStartDate(start.format(datesetting));
				jQuery('.src-dates #checkOut').data('daterangepicker').setEndDate(start.format(datesetting));
			}
			else
			{
				var startdate = start.format(datesetting);
				var new_date = moment(startdate, datesetting).add(1, 'd');
				var date = new_date.format('DD') + '-' + new_date.format('MM') + '-' + new_date.format('YYYY');
				var diffformet = moment(date, 'DD-MM-YYYY').format('YYYY-MM-DD');
				var diff = (new Date(diffformet) - new Date(start.format('YYYY-MM-DD')));
				jQuery('.src-dates #checkIn').data('daterangepicker').setStartDate(start.format(datesetting));
				jQuery('.src-dates #checkIn').data('daterangepicker').setEndDate(start.format(datesetting));
				jQuery('.src-dates #checkOut').data('daterangepicker').setStartDate(moment(date, 'DD-MM-YYYY').format(datesetting));
				jQuery('.src-dates #checkOut').data('daterangepicker').setEndDate(moment(date, 'DD-MM-YYYY').format(datesetting));
			}
			jQuery('.cnt-nights').html(diff/1000/60/60/24);
		});
		
		jQuery('#checkIn').on('hide.daterangepicker', function(ev, picker) {
			jQuery(this).on('apply.daterangepicker', function(ev, picker) {
				var currentDate = moment(jQuery('.src-dates #checkIn').val(), datesetting).add(1,'days');
				jQuery('.src-dates #checkOut').daterangepicker({
					timeZone : timezone,
					singleDatePicker: true,
					locale:{format:datesetting,
					daysOfWeek:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].daysOfWeek:''),
					monthNames:((datepickerlocale[languagecode]!==undefined)?datepickerlocale[languagecode].monthNames:''),
					},
					minDate: currentDate,
					opens: 'left' //opens: 'center'
				}, function(start, end, label) {
					
					var diff_ci_date = moment(jQuery('.src-dates #checkIn').val(), datesetting).format('YYYY-MM-DD');
					var diff = (new Date(start.format('YYYY-MM-DD')) - new Date(diff_ci_date));
					
					if(diff > 0)
					{
						jQuery('.src-dates #checkOut').data('daterangepicker').setStartDate(start.format(datesetting));
						jQuery('.src-dates #checkOut').data('daterangepicker').setEndDate(start.format(datesetting));
					}
					else
					{
						var startdate = start.format(datesetting);
						var new_date = moment(startdate, datesetting).add(1, 'd');
						var date = new_date.format('DD') + '-' + new_date.format('MM') + '-' + new_date.format('YYYY');
						var diffformet = moment(date, 'DD-MM-YYYY').format('YYYY-MM-DD');
						var diff = (new Date(diffformet) - new Date(start.format('YYYY-MM-DD')));
						jQuery('.src-dates #checkIn').data('daterangepicker').setStartDate(start.format(datesetting));
						jQuery('.src-dates #checkIn').data('daterangepicker').setEndDate(start.format(datesetting));
						jQuery('.src-dates #checkOut').data('daterangepicker').setStartDate(moment(date, 'DD-MM-YYYY').format(datesetting));
						jQuery('.src-dates #checkOut').data('daterangepicker').setEndDate(moment(date, 'DD-MM-YYYY').format(datesetting));
					}
					jQuery('.cnt-nights span').html(diff/1000/60/60/24);
				});
				jQuery('#checkOut').trigger( "click" );
			});
		});
		
		jQuery(".lvl2").click(function (e) {
			if(jQuery(e.target).attr("value") != '')
			{
				jQuery('#sel_destiny').val(jQuery(e.target).text());
				jQuery('#sel_destiny').attr('option',jQuery(e.target).attr('value'));
				jQuery("#destination").val(jQuery('#sel_destiny').attr('option'));
				jQuery(".dropdown-box").slideToggle(150);
			}
		});

		jQuery(".dropdown .ctrl-item").click(function () { jQuery(this).next(".dropdown-box").slideToggle(180); });

        //KK 123
		jQuery("#checkIn, #checkOut ").click(function () { jQuery('.destinationList').slideUp(60); });
        //KK 123
        jQuery('.destinationList .destin-wrap').click(function(){
			if(jQuery('#sel_destiny').val() != '')
			{
				jQuery('.clearSelection').show();
				jQuery('.destidown').hide();
			}
			else
			{
				jQuery('.destidown').show();
				jQuery('.clearSelection').hide();
			}
		});
		
		jQuery('.clearSelection').click(function(){
			jQuery('#sel_destiny').val('');
			jQuery('.destidown').show();
			jQuery('.clearSelection').hide();
		});
	//});
	jQuery( document ).on( "click", function(e)
{
    var container = jQuery('.resboxnew, .crsbookingbox, .crsproperty, .dropdown, .ctrl-item, #destination, .destidown, .clearSelection');

    if (!container.is(e.target) 
        && container.has(e.target).length == 0)
    {
        jQuery('.destinationList').hide();
    }
    //return false;
});
</script>
