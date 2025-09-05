<?php 

namespace App\Abstract;

class DTO {
  public function toArray(){
    return get_object_vars($this)
  }
}