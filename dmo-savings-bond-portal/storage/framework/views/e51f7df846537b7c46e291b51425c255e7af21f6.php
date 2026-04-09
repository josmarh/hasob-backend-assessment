

<div class="card">
    
    <div class="row g-0">
        <!-- <div class="col-md-1">
            <img src="<?php echo e(asset('imgs/user.png')); ?>" alt="..." class="card-img">
        </div> -->
        <div class="col-md-12">
            <div class="card-body">
                <?php
                    $detail_page_url = route('sb.offers.show', $data_item->id);
                ?>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">
                            <a href='<?php echo e($detail_page_url); ?>'><?php echo e($data_item->id); ?></a>
                        </h4>
                    </div>

                    <div class="ms-auto d-flex gap-2"> 
                        <a data-toggle="tooltip" 
                            title="Edit" 
                            data-val='<?php echo e($data_item->id); ?>'
                            role="button" 
                            class="btn-edit-mdl-offer-modal inline-block mr- btn btn-outline-primary rounded-pill" href="#">
                            <i class="bx bxs-edit txt-warning" style="font-size: 1.3rem; margin: 0;"></i>
                        </a>
                        <a data-toggle="tooltip" 
                            title="Delete" 
                            data-val='<?php echo e($data_item->id); ?>' 
                            role="button"
                            class="btn-delete-mdl-offer-modal inline-block mr- btn btn-outline-danger rounded-pill" href="#">
                            <i class="bx bxs-trash-alt txt-danger" style="font-size: 1.3rem; margin: 0;"></i>
                        </a>
                    </div>
                </div>

                <!-- <p class="card-text">Sub Text</p> -->
                <span id="spn_offer_status">
                <?php if(isset($data_item->status) && empty($data_item->status)==false): ?>
                    <span class="badge bg-<?php echo e($data_item->status == 'active' ? 'success' : 'secondary'); ?>">
                        <?php echo e(ucfirst($data_item->status)); ?>

                    </span>
                <?php else: ?>
                    N/A
                <?php endif; ?>
                </span>
                <p class="card-text">
                    <small class="text-muted">
                        Created: <?php echo e(\Carbon\Carbon::parse($data_item->created_at)->format('l jS F Y')); ?> - <?php echo \Carbon\Carbon::parse($data_item->created_at)->diffForHumans(); ?>

                    </small>
                </p>
            </div>
        </div>
    </div>

</div>
<?php /**PATH /home/josmar/Documents/hasob-job-assessment/Backend-assessment-test-main/php-laravel resources/dmo-savings-bond-module/src/../resources/views/pages/offers/card_view_item.blade.php ENDPATH**/ ?>