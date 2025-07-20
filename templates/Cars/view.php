<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Car $car
 */
?>
<style>
  img.image-test {
    /* margin-left: 393px; */
    margin-top: 120;
    width: 800px;
    margin: 0 auto;
}
div#alignthetb {
    margin-left: 555px;
    margin-top: 32px;
    /* border: 1px solid; */
}

th#\#data {
    color: white;
    font-weight: 900;
    font-size: 23px;
}
    th#\#chdes {
        color: #ed563b;
    font-size: 23px;
}
table {
font-family: arial, sans-serif;
border-collapse: collapse;
width: 660px;
margin: 0 auto;
display: block;
margin-left: -150px;
margin-top: -197px;

}

td, th {
border: 1px solid white;
text-align: center;
padding: 20px;
width: 280px;
}

tr {
background-color:black;
}
</style>

    <?php echo $this->element('header/adminpanelheader') ?>

    <?= $this->Html->css(['admincss']) ?>

   
    <div class="row" class="contaiwidth">
        <h1 id="headtest">Car View Details</h1>
        <div class="col-12">
        <td><?php echo $this->Html->image($car->image,['width'=>'500px','class'=>'image-test'])?></td>
        <div id="alignthetb">
      <table>
<tr>
    <th id="#chdes">Car Name</th><br>
    <th id="#data"><?= h($car->name) ?></th><br>
</tr>
<tr>
    <th  id="#chdes">Car Brand</th><br>
    <th id="#data"><?= $car->has('brand') ? $this->Html->link($car->brand->name, ['controller' => 'Brands', 'action' => 'view', $car->brand->id]) : '' ?></th><br>
</tr>
<tr>
    <th  id="#chdes">Car Model</th><br>
    <th id="#data" ><?= h($car->model) ?></th><br>
</tr>
<tr>
    <th  id="#chdes">Car Color</th><br>
    <th id="#data"><?= h($car->color) ?></th><br>
</tr>
<tr>
    <th  id="#chdes">Car Description</th><br>
    <th id="#data"><?= h($car->description) ?></th><br>
</tr>



</table>
                     </div>        
        </div>

  
    </div>
