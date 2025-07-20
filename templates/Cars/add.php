<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Car $car
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $brands
 */
?>
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
 <?php echo $this->element('header/adminpanelheader') ?>

<?= $this->Html->css(['admincss']) ?>
  <div
      class="max-w-screen-xl m-0 sm:m-20 bg-white shadow sm:rounded-lg flex justify-center flex-1"
    >
      <div class="lg:w-1/2 xl:w-5/12 p-6 sm:p-12">
        <div>
          <img
            src="https://storage.googleapis.com/devitary-image-host.appspot.com/15846435184459982716-LogoMakr_7POjrN.png"
            class="w-32 mx-auto"
          />
        </div>
        <div class="mt-12 flex flex-col items-center">
          <h1 class="text-2xl xl:text-3xl font-extrabold">
            Sign up
          </h1>
          <div class="w-full flex-1 mt-8">
            

            <div class="mx-auto max-w-xs">
            <?= $this->Form->create($car, ['type'=>'file']) ?>
           
            <?php echo $this->Form->control('users_id', ['options' => $users,'label'=>false]);?>
          
                <?php echo $this->Form->control('name',['placeholder'=>'Name','id'=>'name','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                <h5 id="usercheck" style="color: red;">
                        **Name is missing
                    </h5>
                <?php echo $this->Form->control('brands_id', ['options' => $brands,'id'=>'brand','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                <h5 id="brandcheck" style="color: red;">
                        **Brand is missing
                    </h5>
                    <label for="models">Models</label>
                    <?php echo $this->Form->select('model', ['Baleno Sigma'=>'Baleno Sigma', 'Baleno Delta'=>'Baleno Delta', 'Baleno Delta AMT'=>'Baleno Delta AMT', 'Baleno Delta CNG'=>'Baleno Delta CNG', 'Baleno Zeta'=>'Baleno Zeta','Baleno Zeta AMT'=>'Baleno Zeta AMT','Baleno Zeta CNG'=>'Baleno Zeta CNG','Baleno Alpha'=>'Baleno Alpha'],['id'=>'modal','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                    <h5 id="modelcheck" style="color: red;">
                        **Model is missing
                    </h5>
                    <label for="make">Make</label>
                    <?php echo $this->Form->select('make', ['2023'=>'2023', '2022'=>'2022', '2021'=>'2021', '2020'=>'2020','2019'=>'2019'],['id'=>'make','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                    <h5 id="makecheck" style="color: red;">
                        **Make is missing
                    </h5>
                    
                    <label for="models">Color</label>
                    <?php echo $this->Form->select('color', ['White'=>'White', 'Red'=>'Red', 'Grey'=>'Grey', 'Brown'=>'Brown','Blue'=>'Blue','Black'=>'Black'],['class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                                       
                    <label for="models">Description</label>
                    <?php echo $this->Form->textarea('description',['id'=>'description','placeholder'=>'Description','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                    <h5 id="descriptioncheck" style="color:red;">
                        **Description is missing
                    </h5>
                    <?php echo $this->Form->control('image_file', ['type' => 'file','id'=>'image']); ?>
                    <h5 id="imagecheck" style="color:red;">
                        **Image is missing
                    </h5>  
                    <?php echo $this->Form->control('status',['label'=>false,'id'=>'status','value'=>'1','placeholder'=>'Status','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                <?php echo $this->Form->control('role',['label'=>false,'id'=>'role','value'=>'1','placeholder'=>'Role','class'=>'w-full px-2 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white']); ?>
                

                <input type="submit" id="submitbtn2" value="Submit" class="btn btn-primary">
            <?= $this->Form->end() ?>
             
          
              <p class="mt-6 text-xs text-gray-600 text-center">
                I agree to abide by templatana's
                <a href="#" class="border-b border-gray-500 border-dotted">
                  Terms of Service
                </a>
                and its
                <a href="#" class="border-b border-gray-500 border-dotted">
                  Privacy Policy
                </a>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex-1 bg-indigo-100 text-center hidden lg:flex">
        <div
          class="m-12 xl:m-16 w-full bg-contain bg-center bg-no-repeat"
          style="background-image: url('/img/nexa1.jpg');"
        ></div>
      </div>
    </div>
    <div class="REMOVE-THIS-ELEMENT-IF-YOU-ARE-USING-THIS-PAGE hidden treact-popup fixed inset-0 flex items-center justify-center" style="background-color: rgba(0,0,0,0.3);">
        <div class="max-w-lg p-8 sm:pb-4 bg-white rounded shadow-lg text-center sm:text-left">
          
          <h3 class="text-xl sm:text-2xl font-semibold mb-6 flex flex-col sm:flex-row items-center">
            <div class="bg-green-200 p-2 rounded-full flex items-center mb-4 sm:mb-0 sm:mr-2">
              <svg class="text-green-800 inline-block w-5 h-5" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
              </div>
            Free TailwindCSS Component Kit!
          </h3>  
          <p>I recently released Treact, a <span class="font-bold">free</span> TailwindCSS Component Kit built with React.</p>
          <p class="mt-2">It has 52 different UI components, 7 landing pages, and 8 inner pages prebuilt. And they are customizable!</p>
          <div class="mt-8 pt-8 sm:pt-4 border-t -mx-8 px-8 flex flex-col sm:flex-row justify-end leading-relaxed">
            <button class="close-treact-popup px-8 py-3 sm:py-2 rounded border border-gray-400 hover:bg-gray-200 transition duration-300">Close</button>
            <a class="font-bold mt-4 sm:mt-0 sm:ml-4 px-8 py-3 sm:py-2 rounded bg-purple-700 text-gray-100 hover:bg-purple-900 transition duration-300 text-center" href="https://treact.owaiskhan.me" target="_blank">See Treact</a>
          </div>
        </div>
      </div>
   
    

     
