<?php

namespace ReactphpX\MySQL;

interface TransactionInterface
{
    public function transaction(callable $callable);
   
}
