<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1445 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
$t0 = __loadI64($l3 + 8);
$l7 = $t0;
$t1 = ($l7 !== 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64((($l0 + 2176) & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 2168);
$t5 = __loadI64((($t4 + 8) & 0xFFFFFFFF));
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
__fill($__bloodpdfEngineM, $l5, 0, 64);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l7 === 0);
if ($t7) { break 2; }
F1833::run($l3, $l5);
F908::run($l4, 0);
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$t8 = __loadI64($l3 + 8);
$l6 = $t8;
$l7 = $l6;
$t9 = ($l6 !== 0);
if ($t9) { break 2; }
} while (false);
do {
do {
$t10 = ($l2 === 0);
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, $l1, 64);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, 0, 64);
} while (false);
F1833::run($l3, ($l5 + 64) & 0xFFFFFFFF);
F908::run($l4, 0);
$l7 = $l6;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
return $l7;
}
}
