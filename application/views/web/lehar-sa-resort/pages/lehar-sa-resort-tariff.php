<script>
$(document).ready(function(){
    $('.mySlider').owlCarousel({
        loop: true,
        items: 1,
        nav: true,
        autoplay: true,
        autoplayTimeout: 5000,   // 5 seconds between slides
        autoplaySpeed: 1000,     // animation speed
        smartSpeed: 800,         // smooth transition
        autoplayHoverPause: false
    });
});
</script>




<section id="breadcrumb"><div class="container"><div class="row"><div class="col-md-12"><ol class="breadcrumb">
    <li><a href="<?php echo base_url(); ?>"><i class="fa fa-home" aria-hidden="true"></i></a></li>
    <li><a href="<?php echo base_url(); ?>lehar-sa-resort-tariff">Lehar-sa Tarrif</a></li>
  </ol>     </div>  
</div></div></section>
<!-- -------add a slider------------------- -->
<div class="owl-carousel owl-theme mySlider">
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox2).jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox3.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox4.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox6.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox7.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox8.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox11.jpg" class="img-fluid" alt=""></div>
    <div class="item"><img src="https://pandavhotels.com/web_components/images/ssimagebox12.jpg" class="img-fluid" alt=""></div>
</div>
<!-- -------add a slider--------------------- -->

<section class="p70">
<div class="container">
  <!-- <div class="col-md-12">
        <div class="alert alert-success">
          <h5><i class="fas fa-star me-2"></i> Package Notes</h5>
          <ul style="list-style-type: disc; padding-left: 20px;">
          <li>Management reserves the right to revise room tariffs at any time based on demand, seasonality, and occupancy.</li>
           <li>A minimum 2-night stay is required during long weekends.</li>
            </ul>
        </div>
      </div>
      <---add here 1 oct--------------------- -->
<div class="row">
  <!--   <div class="col-md-12">
        <h4 style="background: #134c49; color: #fff; text-align: center; padding: 10px;"> Lehar Sa Tariff (Incl GST)</h4>
    </div>

    <div class="col-md-12">
        <table class="table table-bordered" style="border: 2px solid #134c49;">
            <thead style="background: #134c49; color: #fff;">
                <tr>
                    <th scope="col" style="border-color: #134c49;">Particulars</th>
                    <th scope="col" style="border-color: #134c49;">Inventory</th>
                    <th scope="col" style="border-color: #134c49;">Breakfast</th>
                    <th scope="col" style="border-color: #134c49;">Breakfast, Lunch & Dinner</th>
                </tr>
            </thead>
            <tbody style="background: #fff;">
                <tr>
                    <td style="border-color: #134c49;">Luxury Cottage</td>
                    <td style="border-color: #134c49;">4</td>
                    <td style="border-color: #134c49;">10500</td>
                    <td style="border-color: #134c49;">13000</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">Luxury Cottage with Balcony</td>
                    <td style="border-color: #134c49;">3</td>
                    <td style="border-color: #134c49;">12000</td>
                    <td style="border-color: #134c49;">14500</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">Jungle Suit with Private Terrace</td>
                    <td style="border-color: #134c49;">2</td>
                    <td style="border-color: #134c49;">15500</td>
                    <td style="border-color: #134c49;">18000</td>
                </tr>
                <tr>
                    <td colspan="2" style="border-color: #134c49;">Extra Child (Above 5 - 18 years)</td>
                    <td style="border-color: #134c49;">2000</td>
                    <td style="border-color: #134c49;">3000</td>
                </tr>
                <tr>
                    <td colspan="2" style="border-color: #134c49;">Extra Person (Above 18 years)</td>
                    <td style="border-color: #134c49;">3000</td>
                    <td style="border-color: #134c49;">4000</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-md-12 mt-4">
        <table class="table table-bordered" style="border: 2px solid #134c49;">
            <thead style="background: #134c49; color: #fff;">
                <tr>
                    <th scope="col" style="border-color: #134c49;">Long Weekends</th>
                    <th scope="col" style="border-color: #134c49;">Inventory</th>
                    <th scope="col" style="border-color: #134c49;">Breakfast</th>
                    <th scope="col" style="border-color: #134c49;">Breakfast, Lunch & Dinner</th>
                </tr>
            </thead>
            <tbody style="background: #fff;">
                <tr>
                    <td style="border-color: #134c49;">Luxury Cottage</td>
                    <td style="border-color: #134c49;">4</td>
                    <td style="border-color: #134c49;">12500</td>
                    <td style="border-color: #134c49;">15000</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">Luxury Cottage with Balcony</td>
                    <td style="border-color: #134c49;">3</td>
                    <td style="border-color: #134c49;">14000</td>
                    <td style="border-color: #134c49;">16500</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">Jungle Suit with Private Terrace</td>
                    <td style="border-color: #134c49;">2</td>
                    <td style="border-color: #134c49;">17500</td>
                    <td style="border-color: #134c49;">20000</td>
                </tr>
                <tr>
                    <td colspan="2" style="border-color: #134c49;">Extra Child (Above 5 - 18 years)</td>
                    <td style="border-color: #134c49;">2000</td>
                    <td style="border-color: #134c49;">3000</td>
                </tr>
                <tr>
                    <td colspan="2" style="border-color: #134c49;">Extra Person (Above 18 years)</td>
                    <td style="border-color: #134c49;">3000</td>
                    <td style="border-color: #134c49;">4000</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-md-12 mt-4">
        <h4 style="background: #134c49; color: #fff; text-align: center; padding: 10px;">Long Weekend dates</h4>
    </div>
    
    <div class="col-md-6">
        <table class="table table-bordered" style="border: 2px solid #134c49;">
            <thead style="background: #134c49; color: #fff;">
                <tr>
                    <th scope="col" style="border-color: #134c49;">Dates</th>
                    <th scope="col" style="border-color: #134c49;">Occasion</th>
                </tr>
            </thead>
            <tbody style="background: #fff;">
                <tr>
                    <td style="border-color: #134c49;">March 28 - March 31</td>
                    <td style="border-color: #134c49;">Gudi Padwa</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">18 Apr - 20 Apr</td>
                    <td style="border-color: #134c49;">Good Friday</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">August 8 - August 10</td>
                    <td style="border-color: #134c49;">Raksha Bandhan</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">August 15 - August 17</td>
                    <td style="border-color: #134c49;">Independence Day</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">October 2 - October 5</td>
                    <td style="border-color: #134c49;">Dussehra</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-md-6">
        <table class="table table-bordered" style="border: 2px solid #134c49;">
            <thead style="background: #134c49; color: #fff;">
                <tr>
                    <th scope="col" style="border-color: #134c49;">Dates</th>
                    <th scope="col" style="border-color: #134c49;">Occasion</th>
                </tr>
            </thead>
            <tbody style="background: #fff;">
                <tr>
                    <td style="border-color: #134c49;">October 17 - October 27</td>
                    <td style="border-color: #134c49;">Diwali</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">December 25 - January 5</td>
                    <td style="border-color: #134c49;">Christmas & New Year</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">January 23 - January 26</td>
                    <td style="border-color: #134c49;">Republic Day</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">January 30 - February 1</td>
                    <td style="border-color: #134c49;">Maha Shivratri</td>
                </tr>
                <tr>
                    <td style="border-color: #134c49;">March 03 - March 05</td>
                    <td style="border-color: #134c49;">Holi</td>
                </tr>
            </tbody>
        </table>
    </div>  -->
</div>
<!-- add hrer 1 oct ------------------------------- -->
<!-- add hrer 10 oct ------------------------------- -->

                  <style>
   
    h2 {
        text-align: center;
        color: #134c49;
       color: #134c49;
    margin-bottom: 25px;
    margin-top: -12px;
        font-size: 40px;
    font-weight: 600;
    }
    table {
        width: 100%;
        border-collapse: unset;
        margin-bottom: 40px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px 15px;
        border: 1px solid #134c49;
        text-align: left;
        vertical-align: top;
    }
    th {
        background-color: #134c49;
        color: #fff;
        font-size: 16px;
    }
    tr:nth-child(even) {
        background-color: #eaf0ef;
    }
    
    .package-category {
        background-color: #134c49;
        color: #fff;
        font-weight: bold;
        text-align: center;
        font-size: 18px;
    }
    .subheading {
        font-weight: bold;
        color: #134c49;
    }
    .inclusions {
        white-space: pre-line;
    }
    .section-title {
        background-color: #134c49;
        color: white;
        text-align: left;
        padding: 10px;
        font-size: 20px;
    }
    @media screen and (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }
        th {
            position: sticky;
            top: 0;
            background-color: #134c49;
            color: white;
        }
        td {
            border: none;
            border-bottom: 1px solid #134c49;
            padding-left: 50%;
            position: relative;
        }
        td:before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            font-weight: bold;
        }
    }
</style>



<!-- ----package notes---------------- -->
 <div class="col-md-12">
        <div class="alert alert-success">
          <h5><i class="fas fa-star me-2"></i> Package Notes</h5>
          <ul style="padding-left: 22px;" class="mb-0">
            <li style="list-style-type:  disc;">Management reserves the right to revise room tariffs at any time based on demand, seasonality, and occupancy.</li>
            <li style="list-style-type:  disc;">A minimum 2-night stay is required during long weekends.</li>
          
          </ul>
        </div>
      </div>
 <!-----------package notes--start-------->
 <h2 style="
    margin-bottom: 25px;
    margin-top: 24px;
    ">Luxury Cottage</h2>
<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;" colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>10,500</td>
            <td>No Discount</td>
            <td>10,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td><s>21,000</s></td>
            <td>Upto 10%</td>
            <td>19,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>31,500</s></td>
            <td>Upto 15%</td>
            <td>27,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>12,500</td>
            <td>No Discount</td>
            <td>12,500</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td><s>25,000</s></td>
            <td>Upto 10%</td>
            <td>24,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 +1 Stick Barbeque during Dinner</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>37,500</s></td>
            <td>Upto 15%</td>
            <td>32,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 +1 Stick Barbeque during Dinner</td>
        </tr>
    </tbody>
</table>

<!-- ---2nd---------------- -->
<h2>Luxury Cottage with Balcony</h2>
<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;"  colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>12,000</td>
            <td>No Discount</td>
            <td>12,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td><s>24,000</s></td>
            <td>Upto 10%</td>
            <td>21,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>36,000</s></td>
            <td>Upto 15%</td>
            <td>31,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>14,000</td>
            <td>No Discount</td>
            <td>14,500</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td><s>28,000</s></td>
            <td>Upto 10%</td>
            <td>25,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 2+1 Stick Barbeque during Dinner</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>42,000</s></td>
            <td>Upto 15%</td>
            <td>36,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 2+1 Stick Barbeque during Dinner + Hi-Tea Picnic at Denwa River</td>
        </tr>
    </tbody>
</table>

<!-- --------3rd-------------------- -->
<h2>Jungle Suite With Private Terrace</h2>
<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;"  colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>15,500</td>
            <td>No Discount</td>
            <td>15,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02&nbsp;Nights</td>
            <td><s>31,000</s></td>
            <td>Upto 10%</td>
            <td>28,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery</td>
        </tr>
        <tr>
            <td>03&nbsp;Nights</td>
            <td><s>46,500</s></td>
            <td>Upto 15%</td>
            <td>42,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + 2+1 Barbeque during Dinner + Activities - Bird watching, Village Tour, Pottery + Hi-Tea Picnic at Denwa River</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>17,500</td>
            <td>No Discount</td>
            <td>17,500</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02&nbsp;Nights</td>
            <td><s>35,000</s></td>
            <td>Upto 10%</td>
            <td>31,500</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Complimentary Tea / Coffee during whole stay + Couple Spa (01 time only - 60 min) + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 + 1 Barbeque</td>
        </tr>
        <tr>
            <td>03&nbsp;Nights</td>
            <td><s>52,500</s></td>
            <td>Upto 15%</td>
            <td>45,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Complimentary Tea / Coffee during whole stay + Couple Spa (01 time only - 60 min) + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 + 1 Barbeque + Hi-Tea Picnic at Denwa River</td>
        </tr>
    </tbody>
</table>


<!-- --------package notes-end---------------- -->

<!-- ---for long weekend----------------- -->
<!-- ---------1st----------------- -->
<h2>LONG WEEKENDS </h2><h2> Luxury Cottage</h2>

<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;"  colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>12,500</td>
            <td>No Discount</td>
            <td>12,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td>25,000</td>
            <td>No Discount</td>
            <td>25,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>37,500</s></td>
            <td>Upto 10%</td>
            <td>34,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>14,500</td>
            <td>No Discount</td>
            <td>14,500</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td>29,000</td>
            <td>No Discount</td>
            <td>29,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 +1 Stick Barbeque during Dinner</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>43,500</s></td>
            <td>Upto 10%</td>
            <td>39,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 +1 Stick Barbeque during Dinner</td>
        </tr>
    </tbody>
</table>

<!-- ------2nd----------------- -->
<h2>Luxury Cottage with Balcony</h2>

<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;"  colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>14,000</td>
            <td>No Discount</td>
            <td>14,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td>28,000</td>
            <td>No Discount</td>
            <td>28,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>42,000</s></td>
            <td>Upto 10%</td>
            <td>38,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>16,000</td>
            <td>No Discount</td>
            <td>16,000</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02 Nights</td>
            <td>32,000</td>
            <td>No Discount</td>
            <td>32,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 2+1 Stick Barbeque during Dinner</td>
        </tr>
        <tr>
            <td>03 Nights</td>
            <td><s>48,000</s></td>
            <td>Upto 10%</td>
            <td>43,500</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling , 2+1 Stick Barbeque during Dinner + Hi-Tea Picnic at Denwa River</td>
        </tr>
    </tbody>
</table>

<!-- --------3rd--------------- -->
<h2>Jungle Suite With Private Terrace</h2>

<table>
    <thead>
        <tr class="package-category"><td style="text-align:center;"  colspan="5">Stay with Breakfast</td></tr>
        <tr>
            <th>Room Nights</th>
            <th>Cottages Tariff</th>
            <th>Discount</th>
            <th>Package Price</th>
            <th>Package Inclusions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>01 Night</td>
            <td>17,500</td>
            <td>No Discount</td>
            <td>17,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02&nbsp;Nights</td>
            <td>35,000</td>
            <td>No Discount</td>
            <td>35,000</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery</td>
        </tr>
        <tr>
            <td>03&nbsp;Nights</td>
            <td><s>52,500</s></td>
            <td>Upto 10%</td>
            <td>47,500</td>
            <td>Welcome Drink on Arrival + Breakfast + Complimentary Hi-Tea + Activities - Bird watching, Village Tour, Pottery + Hi-Tea Picnic at Denwa River</td>
        </tr>

        <tr style="background-color: #134c49;" class="package-category"><td style="text-align:center;"  colspan="5">Stay with All Meals (Breakfast, Lunch, Hi-Tea & Dinner)</td></tr>
        <tr>
            <td>01 Night</td>
            <td>19,500</td>
            <td>No Discount</td>
            <td>19,500</td>
            <td>Welcome Drink on Arrival + Breakfast, Lunch, Hi-Tea & Dinner + Activities - Bird watching, Village Tour, Pottery, Cycling</td>
        </tr>
        <tr>
            <td>02&nbsp;Nights</td>
            <td>39,000</td>
            <td>No Discount</td>
            <td>39,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Complimentary Tea/Coffee during stay + Couple Spa (01 time only - 60 min) + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 + 1 Barbeque</td>
        </tr>
        <tr>
            <td>03&nbsp;Nights</td>
            <td><s>58,500</s></td>
            <td>Upto 10%</td>
            <td>53,000</td>
            <td>Welcome Drink on Arrival + Meals - Breakfast, Lunch & Dinner + Complimentary Tea/Coffee during stay + Couple Spa (01 time only - 60 min) + Activities - Bird watching, Village Tour, Pottery, Cycling , 02 + 1 Barbeque + Hi-Tea Picnic at Denwa River</td>
        </tr>
    </tbody>
</table>

<!-- ------for long weekend--------------- -->
<!-- Additional Persons -->
<h2 style="
    margin-bottom: 25px;
    margin-top: 24px;
    ">Additional Persons</h2>
<table>
    <thead>
       <!--  <tr class="section-title">
            <th style="text-align:center;"  colspan="3">Additional Persons</th>
        </tr> -->
        <tr>
            <th>Person Type</th>
            <th>Stay + Breakfast</th>
            <th>Stay + All Meals</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td data-label="Person Type">Extra Child (Above 5-17 Years)</td>
            <td data-label="Stay + Breakfast">2,000</td>
            <td data-label="Stay + All Meals">3,000</td>
        </tr>
        <tr>
            <td data-label="Person Type">Extra Adult (Above 18 Years)</td>
            <td data-label="Stay + Breakfast">3,000</td>
            <td data-label="Stay + All Meals">4,000</td>
        </tr>
    </tbody>
</table>

<!-- Terms & Conditions -->
<h2 style="
    margin-bottom: 25px;
    margin-top: 24px;
    ">Terms & Conditions</h2>
<table>
    <thead>
        <!-- <tr class="section-title">
            <th style="text-align:center;"  colspan="2">Terms & Conditions</th>
        </tr> -->
    </thead>
    <tbody>
        <tr><td colspan="2">Rates are inclusive of taxes; extra charges will apply for additional guests.</td></tr>
        <tr><td colspan="2">Offer valid Monday to Friday only.</td></tr>
        <tr><td colspan="2">Barbeque availability is subject to weather conditions.</td></tr>
        <tr><td colspan="2">Advance booking is mandatory.</td></tr>
        <tr><td colspan="2">Couple spa is subject to availability — please confirm before making a reservation.</td></tr>
        <tr><td colspan="2">Barbeque – Available for One Day Only</td></tr>
        <tr><td colspan="2">Hi-Tea Picnic at Denwa River – One-Day Experience</td></tr>
    </tbody>
</table>

<!-- Long Weekends -->
<h2 style="
    margin-bottom: 25px;
    margin-top: 24px;
    ">Long Weekends Dates 2025-26</h2>
<table>
    <thead>
      <!--   <tr class="section-title">
            <th style="text-align:center;"  colspan="2">Long Weekends Dates 2025-26</th>
        </tr> -->
        <tr>
            <th>Dates</th>
            <th>Occasion</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>23 Jan – 26 Jan 2026    </td><td> Republic Day</td></tr>
        <tr><td>27 Feb – 04 Mar 2026    </td><td> Holi</td></tr>
        <tr><td>03 Apr – 05 Apr 2026    </td><td> Good Friday</td></tr>
        <tr><td>01 May – 03 May 2026    </td><td> Buddha Purnima / Labour Day</td></tr>
        <tr><td>26 Jun – 28 Jun 2026 </td><td>  Muharram</td></tr>
        <tr><td>14 Aug – 16 Aug 2026 </td><td> Independence Day</td></tr>
        <tr><td>04 Sep – 06 Sep 2026 </td><td>  Janmashtami</td></tr>
        <tr><td>11 Sep – 13 Sep 2026 </td><td>   Ganesh Chaturthi</td></tr>
        <tr><td>02 Oct – 04 Oct 2026 </td><td>  Gandhi Jayanti</td></tr>
        <tr><td>16 Oct – 20 Oct 2026 </td><td> Dussehra</td></tr>
        <tr><td>05 Nov – 15 Nov 2026 </td><td> Diwali</td></tr>
        <tr><td>21 Nov – 23 Nov 2026  </td><td> Guru Nanak Jayanti</td></tr>
        <tr><td>25 Dec – 03 Jan 2027  </td><td> Christmas - New Year</td></tr>
        
    </tbody>
</table>



<!-- add hrer 10 oct ------------------------------- -->


</div>

<div class="row">
<div class="col-md-6">
<div class="room-box">
<div id="carousel5" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottage-1.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Jacuzzi - best resort in madhai bhopal"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottage-2.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Jacuzzi- best resort in madhai 1"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottage-3.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Jacuzzi- best resort in madhai 2"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottage-4.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Jacuzzi- best resort in madhai 3"></div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carousel5" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carousel5" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<h3 class="rooms-title">Luxury Cottage</h3>
<p>Experience the essence of pure luxury captured in our Luxury Cottage Jacuzzi offering intimate ambience with personal sit-outs for a rejuvenating exposure.</p>

<div class="row"><div class="col-md-6">

</div><div class="col-md-6">

</div></div>
</div></div><div class="col-md-6">
<div class="room-box">
<div id="carousel4" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottages-1.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Steam - best resort in madhai 4"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottages.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Steam - best resort in madhai 5"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottages-2.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Steam - best resort in madhai 1"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottages-3.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Steam - best resort in madhai 2"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-cottage.webp" class="d-block w-100" alt="Leharsa - Luxury Cottage Steam - best resort in madhai bhopal"></div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carousel4" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carousel4" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<h3 class="rooms-title">Luxury Cottage with Balcony</h3>
<p>Relax in your private haven and feel like a king of the wild in the luxury of one of the best accommodations in the forest resorts at Madhai.</p>

<div class="row"><div class="col-md-6">

</div><div class="col-md-6">

</div></div>
</div></div>
<div class="col-md-12">
<div class="room-box"><div class="row"><div class="col-md-6">
<div id="carousel3" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite.webp" class="d-block w-100" alt="Leharsa - Jungle Suite Steam/Jacuzzi - best resort in madhai - resorts in madhai with swimming pool"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-1.webp" class="d-block w-100" alt="Jungle Suite"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-2.webp" class="d-block w-100" alt="Jungle Suite"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-3.webp" class="d-block w-100" alt="Leharsa - Jungle Suite Steam/Jacuzzi - best resort in madhai - resorts in madhai with swimming pool"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-4.webp" class="d-block w-100" alt="Leharsa - Jungle Suite Steam/Jacuzzi - best resort in madhai bhopal"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-5.webp" class="d-block w-100" alt="Jungle Suite"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-6.webp" class="d-block w-100" alt="Jungle Suite"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-7.webp" class="d-block w-100" alt="Jungle Suite"></div>
    <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/luxury-suite-8.webp" class="d-block w-100" alt="Jungle Suite"></div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carousel3" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carousel3" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div></div>
<div class="col-md-6">
<h3 class="rooms-title">Jungle Suite with Private Terrace</h3>
<p>With wood interiors, large windows, and all modern amenities the Jungle Suite rooms are plush and comfortable, and are an ode to the wildlife the resort is in.</p>

<div class="row"><div class="col-md-6">

</div><div class="col-md-6">

</div></div>

</div></div>
</div></div>
</div>
</section>
<style>
    /* =====================================
   MOBILE FIX – NO OVERLAP (≤576px)
   ===================================== */
@media (max-width: 576px) {

  /* Reset layout flow */
  * {
    box-sizing: border-box;
  }

  .row {
    margin-left: 0;
    margin-right: 0;
  }

  .row::after {
    content: "";
    display: block;
    clear: both;
  }

  /* Section spacing */
  section.p70 {
    padding: 30px 12px;
  }

  /* Prevent overlap between sections */
  section,
  table,
  .room-box,
  .alert,
  h2,
  h3 {
    margin-bottom: 20px;
    clear: both;
  }

  /* Stack columns cleanly */
  .row > [class*="col-"] {
    width: 100%;
    max-width: 100%;
    flex: 0 0 100%;
    margin-bottom: 20px;
  }

  /* Headings */
  h2 {
    font-size: 22px;
    line-height: 1.35;
    text-align: center;
  }

  h3.rooms-title {
    font-size: 18px;
    text-align: center;
  }

  /* Sliders */
  .owl-carousel,
  .carousel {
    width: 100%;
    overflow: hidden;
    margin-bottom: 20px;
  }

  .owl-carousel .item img,
  .carousel-inner img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    border-radius: 8px;
  }

  /* Table → Card layout */
  table {
    display: block;
    width: 100%;
    box-shadow: none;
  }

  thead {
    display: none;
  }

  tbody,
  tr {
    display: block;
    width: 100%;
  }

  tr {
    margin-bottom: 16px;
    padding: 6px 0;
    border: 1px solid #134c49;
    border-radius: 10px;
    background: #ffffff;
  }

  td {
    display: block;
    padding: 10px 14px;
    border: none;
    border-bottom: 1px solid #eaeaea;
    font-size: 14px;
  }

  td:last-child {
    border-bottom: none;
  }

  td::before {
    content: attr(data-label);
    font-weight: 600;
    color: #134c49;
    display: block;
    margin-bottom: 4px;
  }

  /* Package category row */
  .package-category {
    font-size: 15px;
    padding: 10px;
    text-align: center;
  }

  /* Text */
  p {
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 15px;
  }

  /* Alerts */
  .alert {
    font-size: 13px;
    padding: 12px;
  }

}

</style>