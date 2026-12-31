<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F215 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __loadI3216U($l1 + 100);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l1 + 96);
$t3 = F216::run($l2, $t2);
$t4 = __loadF64($l1 + 8);
$l6 = \unpack('q', \pack('e', ($t3 - $t4)))[1];
break 2;
} while (false);
$t5 = __loadI64($l1 + 40);
$l6 = $t5;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = (((int)(($l6 === 0))) === 0);
if ($t6) { break 1; }
$l4 = 0;
$l6 = 0;
break 4;
} while (false);
do {
do {
do {
$t7 = __loadI32($l1 + 32);
$l8 = ($t7 + $l7) & 0xFFFFFFFF;
$t8 = __loadI32((($l8 + 84) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = !__ltu64($l9, $l4);
if ($t9) { break 1; }
$l9 = ($l3 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t10 = __loadI328U($l9 + 2852);
$t11 = (($t10 & 6) === 2);
if ($t11) { break 2; }
$t12 = __loadI328U($l9 + 2901);
$t13 = $t12;
if ($t13) { break 2; }
} while (false);
F215::run($l5, $l8, $l2, $l3, $l4);
$t14 = __loadI64($l5);
$t15 = ($t14 === 1);
if ($t15) { break 2; }
} while (false);
$l6 = __add64($l6, -1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = __loadF64($l8 + 8);
$t17 = __loadF64($l1 + 8);
$t18 = __loadI64($l5 + 8);
$l6 = \unpack('q', \pack('e', (($t16 - $t17) + (\unpack('e', \pack('q', $t18))[1]))))[1];
} while (false);
$l4 = 1;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
