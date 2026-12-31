<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1793 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1623::run($l3, $l1, $l2, 50.0);
$t0 = __loadI328U($l3 + 40);
$l4 = $t0;
$t1 = __loadF64($l3 + 8);
$l5 = $t1;
$t2 = __loadF64($l3);
$l6 = $t2;
$l2 = 0;
$l1 = 0;
do {
do {
do {
do {
$t3 = __loadI328U($l3 + 16);
$t4 = ($t3 + 4294967295) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
$l6 = __fdiv($l5, (100.0));
$l1 = 1;
break 3;
} while (false);
$l6 = __fdiv($l5, (100.0));
$l1 = 1;
break 2;
} while (false);
$l1 = 1;
$l6 = 0.5;
} while (false);
$t5 = __loadF64($l3 + 32);
$l7 = $t5;
$t6 = __loadF64($l3 + 24);
$l5 = $t6;
do {
do {
do {
do {
do {
$t7 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 5; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 2; } else { break 3; }
} while (false);
$l5 = __fdiv($l7, (100.0));
break 3;
} while (false);
$l5 = __fdiv($l7, (100.0));
break 2;
} while (false);
$l5 = 0.5;
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0 + 24, $l2);
__storeF64($l0 + 16, $l5);
__storeI328($l0 + 8, $l1);
__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
