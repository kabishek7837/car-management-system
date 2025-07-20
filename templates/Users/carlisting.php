<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'Car Management System';
?>
 <?php echo $this->element('header/adminpanelheader') ?>

<?= $this->Html->css(['admincss']) ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row" id="proBanner">
              <div class="col-12">
              <div class="input-group mb-4">
  <input type="text" class="form-control" id="advanced-search-input" placeholder="phrase in:column1,column2">
  <button class="btn btn-primary" id="advanced-search-button" type="button">
    <i class="fa fa-search"></i>
  </button>
</div>
<div id="datatable">
</div>
                <span class="d-flex align-items-center purchase-popup">
                  <p>Like what you see? Check out our premium version for more.</p>
                  <a href="https://github.com/BootstrapDash/ConnectPlusAdmin-Free-Bootstrap-Admin-Template" target="_blank" class="btn ml-auto download-button">Download Free Version</a>
                  <a href="http://www.bootstrapdash.com/demo/connect-plus/jquery/template/" target="_blank" class="btn purchase-button">Upgrade To Pro</a>
                  <i class="mdi mdi-close" id="bannerClose"></i>
                </span>
              </div>
            </div>
            <div class="d-xl-flex justify-content-between align-items-start">
              <h2 class="text-dark font-weight-bold mb-2"> Overview dashboard </h2>
              
           
            </div>
            <div class="row">
              <div class="col-md-12">
               
                <table class="table align-middle mb-0 bg-white table table-hover" id="datatable">
  <thead class="bg-light">
    <tr>
    <!-- <th><?= $this->Paginator->sort('cars_id') ?></th> -->
    <th><?= $this->Paginator->sort('id') ?></th>
                    <!-- <th><?= $this->Paginator->sort('users_id') ?></th> -->
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('brands_id') ?></th>
                    <th><?= $this->Paginator->sort('model') ?></th>
                    <th><?= $this->Paginator->sort('make') ?></th>
                    <th><?= $this->Paginator->sort('color') ?></th>
                    <th><?= $this->Paginator->sort('description') ?></th>
                    <th><?= $this->Paginator->sort('image') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <!-- <th><?= $this->Paginator->sort('created_at') ?></th> -->
                    <!-- <th><?= $this->Paginator->sort('modified_at') ?></th> -->
                    <th class="actions"><?= __('Actions') ?></th>

                    
    </tr>
  </thead>
  <tbody>
  <?php foreach ($cars as $car): ?>
    <tr>
    <td><?= $this->Number->format($car->id) ?></td>
                    <!-- <td><?= $car->has('user') ? $this->Html->link($car->user->name, ['controller' => 'Users', 'action' => 'view', $car->user->id]) : '' ?></td> -->
                    <td><?= h($car->name) ?></td>
                    <td><?= $car->has('brand') ? $this->Html->link($car->brand->name, ['controller' => 'Brands', 'action' => 'view', $car->brand->id]) : '' ?></td>
                    <td><?= h($car->model) ?></td>
                    <td><?= h($car->make) ?></td>
                    <td><?= h($car->color) ?></td>
                    <td><?= h($car->description) ?></td>
                    <td><?php echo $this->Html->image($car->image)?></td>
                    
                    <td> <?php if($car->status == 1):?>
                        <?= $this->Form->postLink(_('Inactive'), ['action' => 'carStatus', $car->id,$car->status], ['confirm' => _('Are you sure you want to Inactive # {0}?')]) ?>
                   <?php else :?>
                    <?= $this->Form->postLink(_('Active'), ['action' => 'carStatus', $car->id,$car->status], ['confirm' => _('Are you sure you want to active # {0}?')]) ?>              
                <?php endif;?>   </td>
                    <!-- <td><?= h($car->created_at) ?></td> -->
                    <!-- <td><?= h($car->modified_at) ?></td> -->
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['controller'=>'Cars','action' => 'view', $car->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['controller'=>'Cars','action' => 'edit', $car->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['controller'=>'Cars','action' => 'delete', $car->id], ['confirm' => __('Are you sure you want to delete # {0}?', $car->id)]) ?>
                    </td>
      
      
    </tr>
    
    <?php endforeach; ?>
  </tbody>
  <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</table>
                
                   
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="footer-inner-wraper">
              <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © bootstrapdash.com 2020</span>
                <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard templates</a> from Bootstrapdash.com</span>
              </div>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="assets/vendors/chart.js/Chart.min.js"></script>
    <script src="assets/vendors/jquery-circle-progress/js/circle-progress.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>