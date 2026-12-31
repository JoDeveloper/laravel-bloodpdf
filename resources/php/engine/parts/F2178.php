<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2178 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l7 === 352);
if ($t0) { break 2; }
__storeI64((($l6 + $l7) & 0xFFFFFFFF), 0);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 384) & 0xFFFFFFFF, $l6, 352);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 376, $l4);
$t1 = F2176::run(($l6 + 384) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l6 + 376) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$l3 = $t1;
do {
do {
$t2 = __loadI64($l6 + 376);
$l2 = $t2;
$t3 = __loadI64($l6 + 368);
$l4 = __add64($l2, $t3);
$t4 = ($l4 <= 309);
if ($t4) { break 1; }
$l5 = INF;
break 2;
} while (false);
do {
$t5 = ($l4 >= -323);
if ($t5) { break 1; }
$l5 = 0.0;
break 2;
} while (false);
__storeI64($l6 + 360, 44);
__storeI32($l6 + 352, ($l6 + 384) & 0xFFFFFFFF);
$t6 = F2179::run(($l6 + 352) & 0xFFFFFFFF, $l3, $l2, $l5);
$l5 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 736) & 0xFFFFFFFF;
return $l5;
}
}
