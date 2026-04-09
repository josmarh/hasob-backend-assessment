<div class="row">
    <div class="col-md-6 mb-3">
        <!-- Status Field -->
        <div id="div-status" class="form-group">
            <label for="status" class="col-lg-3 col-form-label">Status</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::select('status', [
                    'active' => 'Active',
                    'inactive' => 'Inactive'
                ], null, ['id'=>'status', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <!-- Offer Title Field -->
        <div id="div-offer_title" class="form-group">
            <label for="offer_title" class="col-lg-3 col-form-label">Offer Title</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::email('offer_title', null, ['id'=>'offer_title', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>
</div>

    
<div class="row">
    <div class="col-md-4 mb-3">
        <!-- Start Price Per Unit Field -->
        <div id="div-price_per_unit" class=" mb-3">
            <label for="price_per_unit" class="col-lg- col-form-label">Price Per Unit</label>
            <!-- <div class="col-sm-9"> -->
                <?php echo Form::number('price_per_unit', null, ['id'=>'price_per_unit', 'class' => 'form-control','min' => 0,'max' => 100000000, 'step' => 0.01]); ?>

            <!-- </div> -->
        </div>
        <!-- End Price Per Unit Field -->
    </div>

    <div class="col-md-4 mb-3">
        <!-- Start Max Units Per Investor Field -->
        <div id="div-max_units_per_investor" class=" mb-3">
            <label for="max_units_per_investor" class="col-lg- col-form-label">Max Units Per Investor</label>
            <!-- <div class="col-sm-9"> -->
                <?php echo Form::number('max_units_per_investor', null, ['id'=>'max_units_per_investor', 'class' => 'form-control','min' => 1,'max' => 1000000000]); ?>

            <!-- </div> -->
        </div>
        <!-- End Max Units Per Investor Field -->
    </div>

    <div class="col-md-4 mb-3">
        <!-- Start Interest Rate Pct Field -->
        <div id="div-interest_rate_pct" class=" mb-3">
            <label for="interest_rate_pct" class="col-lg- col-form-label">Interest Rate Pct (%)</label>
            <!-- <div class="col-sm-9"> -->
                <?php echo Form::number('interest_rate_pct', null, ['id'=>'interest_rate_pct', 'class' => 'form-control','min' => 0,'max' => 100, 'step' => 0.01]); ?>

            <!-- </div> -->
        </div>
        <!-- End Interest Rate Pct Field -->
    </div>
</div>

<h6 class="mt-3">Offer Timeline</h6>
<div class="row">
    <div class="col-md-6 mb-3">
        <!-- Offer Start Date Field -->
        <div id="div-offer_start_date" class="form-group">
            <label for="offer_start_date" class="col-lg- col-form-label">Offer Start Date</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::date('offer_start_date', null, ['id'=>'offer_start_date', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <!-- Offer End Date Field -->
        <div id="div-offer_end_date" class="form-group">
            <label for="offer_end_date" class="col-lg- col-form-label">Offer End Date</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::date('offer_end_date', null, ['id'=>'offer_end_date', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <!-- Offer Settlement Date Field -->
        <div id="div-offer_settlement_date" class="form-group">
            <label for="offer_settlement_date" class="col-lg- col-form-label">Offer Settlement Date</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::date('offer_settlement_date', null, ['id'=>'offer_settlement_date', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <!-- Offer Maturity Date Field -->
        <div id="div-offer_maturity_date" class="form-group">
            <label for="offer_maturity_date" class="col-lg- col-form-label">Offer Maturity Date</label>
            <!-- <div class="col-lg-9"> -->
                <?php echo Form::date('offer_maturity_date', null, ['id'=>'offer_maturity_date', 'class' => 'form-control']); ?>

            <!-- </div> -->
        </div>
    </div>
</div>

<!-- Tenor Years Field -->
<div id="div-tenor_years" class="form-group">
    <label for="tenor_years" class="col-lg- col-form-label">Tenor (Years)</label>
    <div class="col-lg-6">
        <?php echo Form::number('tenor_years', null, ['id'=>'tenor_years', 'class' => 'form-control']); ?>

    </div>
</div><?php /**PATH /home/josmar/Documents/hasob-job-assessment/Backend-assessment-test-main/php-laravel resources/dmo-savings-bond-module/src/../resources/views/pages/offers/fields.blade.php ENDPATH**/ ?>