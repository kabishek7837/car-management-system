<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
?>

<!-- ***** Main Banner Area Start ***** -->
<div class="main-banner" id="top">
     
        <?php echo $this->Html->image('nexa1.jpg',['id'=>'bg-video']) ?>


        <div class="video-overlay header-text">
            <div class="caption">
                <h6>Welcome To</h6>
                <h2>Best <em>nexa car</em> in town!</h2>
                <marquee width="60%" direction="left" height="100px">
                Driven by innovation, NEXA has always aspired to create exciting experiences for the world.</marquee>
                <div class="main-button">
                    <a href="contact.html">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Main Banner Area End ***** -->

   <!-- ***** Cars Starts ***** -->
    <section class="section" id="trainers">
        
        <div class="container">

            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Featured <em>Cars</em></h2>
                        <?php echo $this->Html->image('line-dec.png') ?>
                        <p>Nunc urna sem, laoreet ut metus id, aliquet consequat magna. Sed viverra ipsum dolor, ultricies fermentum massa consequat eu.</p>
                    </div>
                </div>
            </div>
            
           
            <div class="row">
            <?= $this->Form->create(null,['type'=>'get']) ?>
    <?= $this->Form->control('key', ['placeholder'=>'Search','label' => false,'value'=>$this->request->getQuery('key')]) ?>
    <!-- <input type="submit" id="searchbtn" value="Submit" class="btn btn-primary"> -->
    <?= $this->Form->end() ?>
            <?php foreach ($cars as $car): ?>

                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                        <?php echo $this->Html->image($car->image)?>
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>11999 </del> &nbsp; <sup>$</sup>11779
                            </span>

                            <h4><?= h($car->name) ?></h4>

                            <p>
                                <i class="fa fa-dashboard"></i> <?= h($car->model) ?> &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> <?= h($car->make) ?> &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details.html">+<?= $this->Html->link(__('View'), ['controller'=>'Cars','action' => 'frontview', $car->id]) ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="paginator">
        <ul class="pagination">
            <!-- <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?> -->
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
            </div>
            

            <br>

            <div class="main-button text-center">
                <!-- <a href="cars.html">View Cars</a> -->
            </div>
        </div>
    </section>
    <!-- ***** Cars Ends ***** -->

    <section class="section section-bg" id="schedule" style="background-image: url(/img/about-fullscreen-1-1920x700.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading dark-bg">
                        <h2>Read <em>About Us</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        <p>Nunc urna sem, laoreet ut metus id, aliquet consequat magna. Sed viverra ipsum dolor, ultricies fermentum massa consequat eu.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-content text-center">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore deleniti voluptas enim! Provident consectetur id earum ducimus facilis, aspernatur hic, alias, harum rerum velit voluptas, voluptate enim! Eos, sunt, quidem.</p>

                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Iusto nulla quo cum officia laboriosam. Amet tempore, aliquid quia eius commodi, doloremque omnis delectus laudantium dolor reiciendis non nulla! Doloremque maxime quo eum in culpa mollitia similique eius doloribus voluptatem facilis! Voluptatibus, eligendi, illum. Distinctio, non!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

  