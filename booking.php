<?php include 'includes/header.php' ?>
<div class="header">
    <img src="bootstrap/images/back-gray.png" alt="Pune to Mumbai" />
    <h2 class="header-title">Booking</h2>
</div>
<section class="container-div">
    <div class="text-left"><button class="top-bar-button" onclick="history.back()">Back to home</button>
    </div>

    <div class="row fade-in-on-scroll">

        <div class="col-lg-8 col-md-7 col-sm-12">
            <div class="form-box">
                <h3>Pick Up Address & Date</h3>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12 ol-md-6 col-sm-12">
                            <label for="">Pick up</label>
                            <input type="text" placeholder="Enter Pick-Up Address" />
                        </div>
                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Date and Time</label>
                            <input type="text" placeholder="Enter Date and Time" />

                        </div>

                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Number Of Days</label>
                            <input type="text" placeholder="Enter Number Of Days" />

                        </div>




                    </div>
                </div>

                <h3>Traveller details</h3>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Name</label>

                            <input type="text" placeholder="Enter Your Full Name" />
                        </div>
                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Email</label>

                            <input type="email" placeholder="Enter Your Email" />
                        </div>
                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Phone Number</label>

                            <input type="text" placeholder="Enter Your Phone Number" />
                        </div>
                        <div class="col-lg-6 ol-md-6 col-sm-12">
                            <label for="">Number of people (optional)</label>

                            <input type="number" placeholder="Enter Number Of People" />
                        </div>

                        <div class="col-lg-12 ol-md-6 col-sm-12">

                            <label for="">Message</label>

                            <textarea placeholder="Enter Your Message"></textarea>
                        </div>
                    </div>

                </div>


                <button class="submit-btn btn-slide">Submit</button>
            </div>


        </div>





        <div class="col-lg-4 col-md-5 col-sm-12">
            <div class="summary-box">
                <div class="d-end">
                    <div>
                        <h3>Total Amount</h3>
                        <small>Inc. all rates and taxes</small>
                    </div>
                    <div>
                        <h3>₹11600</h3>
                    </div>

                </div>
            </div>


            <div class="payment-box">
                <label class="payment-option">
                    <div class="radio-label">
                        <input type="radio" name="payment" checked />
                        <div class="radio-text">
                            <span>Make part payment now</span>
                            <small>Pay the rest to the driver</small>
                        </div>
                    </div>
                    <div class="payment-amount">₹ 5000</div>
                </label>

                <label class="payment-option">
                    <div class="radio-label">
                        <input type="radio" name="payment" />
                        <div class="radio-text">
                            <span>Make full payment now</span>
                        </div>
                    </div>
                    <div class="payment-amount">₹ 11500</div>
                </label>
                <div class="payment-div"> <button class="confirm-btn btn-slide">Pay & Confirm Now</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row fade-in-on-scroll">

        <div class="col-lg-8 col-md-12 col-sm-12">
            <div class="row">
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <div class="form-box">


                        <h3>Booking Details</h3>
                        <div class="mt-3">
                            <div class="d-end">
                                <p class="fw-bold">Pickup City:</p>
                                <p> Pune</p>
                            </div>
                            <div class="d-end">
                                <p class="fw-bold">Trip Type:</p>
                                <p> Local (180 km)</p>
                            </div>
                            <div class="d-end">
                                <p class="fw-bold">Pickup:</p>
                                <p> 11-30-24 at 7:00 AM</p>
                            </div>
                            <div class="d-end">
                                <p class="fw-bold">Dropoff:</p>
                                <p> Mumbai</p>
                            </div>
                            <div class="d-end">
                                <p class="fw-bold">Total Fare:</p>
                                <p> ₹11600</p>
                            </div>
                        </div>

                    </div>
                </div>


                <div class="col-lg-7 col-md-6 col-sm-12">
                    <div class="form-box">
                        <h3>Payment Info</h3>
                        <div class="card-tabs">
                            <button class="active"><i class="bi bi-credit-card-fill"></i>
                                Card</button>
                            <button><img src="bootstrap/images/Gpay.png" alt=""> Gpay</button>
                            <button><i class="bi bi-bank2"></i>
                                UPI / Netbanking</button>
                        </div>
                        <div class="form-group">
                            <div class="row">

                                <div class="col-lg-12 ol-md-6 col-sm-12">
                                    <label>Card number</label>

                                    <input type="text" placeholder="1234 1234 1234 1234" />

                                </div>

                                <div class="col-lg-6 ol-md-6 col-sm-12">

                                    <label>Expiration</label>
                                    <input type="text" placeholder="MM / YY" />
                                </div>
                                <div class="col-lg-6 ol-md-6 col-sm-12">

                                    <label>CVC</label>
                                    <input type="text" placeholder="CVC" />
                                </div>
                                <div class="col-lg-12 ol-md-6 col-sm-12">

                                    <label>Country</label>
                                    <select>
                                        <option>Select</option>
                                        <option>India</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</section>
<?php include 'includes/footer.php' ?>