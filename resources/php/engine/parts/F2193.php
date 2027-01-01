<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2193 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = F1437::run($l2);
$l4 = $t0;
$t1 = F1437::run($l3);
$l5 = $t1;
do {
do {
$t2 = __loadI328U($l0 + 55);
$t3 = $t2;
if ($t3) { break 1; }
F98::run($l1, 1093640, 8);
F2030::run($l1, $l4);
F99::run($l1, 32);
F2030::run($l1, $l5);
F98::run($l1, 1094079, 4);
__storeI328($l0 + 55, 1);
break 2;
} while (false);
do {
$t4 = __loadI64($l0 + 32);
$l6 = $t4;
$t5 = (int)(($l4 < $l6));
$l6 = __sub64($l4, $l6);
$t6 = (($t5 ^ ((int)(($l6 < 0)))) === 0);
if ($t6) { break 1; }
F45::run(1955161129, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2030::run($l1, $l6);
F99::run($l1, 32);
do {
$t7 = __loadI64($l0 + 40);
$l6 = $t7;
$t8 = (int)(($l5 < $l6));
$l6 = __sub64($l5, $l6);
$t9 = ($t8 !== ((int)(($l6 < 0))));
if ($t9) { break 1; }
F2030::run($l1, $l6);
F98::run($l1, 1094780, 4);
break 2;
} while (false);
F45::run(1955161129, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 40, $l5);
__storeI64($l0 + 32, $l4);
}
}
