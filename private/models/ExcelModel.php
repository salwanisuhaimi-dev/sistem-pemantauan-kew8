<?php

/**
 *
 */
class ExcelModel extends Model
{
  protected $table = 'transactions';

  public function getTransactions()
  {
    $query = "
             SELECT * FROM transactions
             ";

    return $this->query($query);
  }
}
