   <script type="text/javascript">
        $( document ).ready(function() {
   $(".pagination a").addClass("intro");
});      
   </script>

         <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <th>S.N.</th>
                        <th style="width: 200px">Title</th>
                        <th>Image</th>                       
                        <th>Order</th>                       
                        <th>Action</th>
                        <th>Status</th>
                      </thead>
                      <?php 

                      $i = max(1, (int) $bannerifo->firstItem()); // numbering continues across pages
                      $sn=0;
                      if(count($bannerifo)>0)
                      { 
                      ?>
                      @foreach($bannerifo as $dataresult)

                   <?php
                      $status=$dataresult->status;
                      $sn++;
                      if($status=="1")
                       {
                        $stts="checked"; 
                                                    
                        }
                       else 
                        {
                         $stts="";
                                                   
                         }
                  $order=$dataresult->order;

                 ?>
                      <tr>
                       <td> {{$i}} </td>
                        <td><?php echo $dataresult->title;?></td>              
                      

                        <!-- <td><?php // echo ucwords($dataresult->category);?></td> -->
                        <td><img src="{{url('/')}}/assets/upload/coursemodule/<?php echo $dataresult->image;?>" style="width: 200px; height: 200px" ></td> 
                        <td>
                      {{$order}}
                    </td>
                      
                         <!-- <td><a href="{{url('/')}}/admin/coursemodule/listing/<?php echo $dataresult->course_id;?>" class="btn btn-primary btn-xs">Manage</a></td> -->
                         <td>
                                 
                        <div class="editDlt">                       
                          <a href="{{url('/')}}/admin/coursemodule/create/<?php echo $course_id;?>/<?php echo $dataresult->uniqueid;?>" title="Edit details">
                          <i class="fa fa-pencil admin-action admin-action-edit" title="Edit"></i><span class="sr-only">Edit</span></a>

                          <a href="javascript:void(0)" onclick="deletefunction('<?php echo $dataresult->uniqueid;?>')"><i class="fa fa-trash-o admin-action admin-action-delete" title="Delete"></i><span class="sr-only">Delete</span></a>
                          </div>
                        </td>
                        <td>
                         <label class="switch">
                            <input type="checkbox" <?php echo $stts;?> onchange="check_status('<?php echo $dataresult->uniqueid;?>')" id="check_box_<?php echo $dataresult->uniqueid;?>">
                            <span class="sliderswitch round"></span>
                          </label>
                        </td>
                      </tr>
                      <?php $i++ ;?>
                      @endforeach
                      <?php
                       }
                       else
                       {?>
                          
                       <tr><td></td><td></td><td></td><td><h5>No record found.</h5></td><td></td></tr>
                    <?php } ?>
                     
                    </table>
                  </div>             
               <div class="text-center tmsPagination">
               <nav>
                    {{ $bannerifo->links() }}
                  </nav>    
               
                </div>
            <?php session()->forget('search'); ?>