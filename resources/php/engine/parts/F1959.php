<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1959 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l10 = 0.0;
$t0 = __loadI6416U($l3 + 20);
$l11 = $t0;
$t1 = __loadI6432U($l3 + 4);
$l12 = $t1;
$t2 = __loadI328U($l3 + 24);
$t3 = __loadF64($l2 + 24);
$l8 = $l8 - $t3;
F1524::run($l0, $l1, $l2, $t2, (($l8 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807))) ? (0.0) : $l8) : (0.0));
do {
$l11 = __add64($l11, $l12);
$l4 = (__ltu64($l11, $l4)) ? $l11 : $l4;
$l4 = ($l7 & 1) ? (__sub64($l4, (((int)(($l4 !== 0)))))) : $l12;
$t4 = !__ltu64($l4, $l6);
if ($t4) { break 1; }
$t5 = __loadF64((($l5 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t5;
} while (false);
$t6 = __loadF64($l2 + 8);
$l13 = $t6;
$l9 = $l9 - $l13;
$t7 = __loadF64($l2);
$l14 = $t7;
$l8 = $l10 - $l14;
do {
do {
do {
$t8 = __loadI64($l2 + 40);
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI32($l2 + 92);
$t11 = ($t10 === 4294967295);
if ($t11) { break 2; }
} while (false);
F171::run($l0, $l2, $l8, $l9);
break 2;
} while (false);
do {
$t12 = ($l8 != (0.0));
if ($t12) { break 1; }
$t13 = ($l9 == (0.0));
if ($t13) { break 2; }
} while (false);
__storeF64($l2 + 8, $l9 + $l13);
__storeF64($l2, $l8 + $l14);
$l3 = ($l0 + 1632) & 0xFFFFFFFF;
$t14 = __loadI6416U($l2 + 100);
$l4 = $t14;
$t15 = __loadI6432U($l2 + 96);
$l12 = $t15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l4 === 0);
if ($t16) { break 2; }
F362::run($l3, $l12, $l8, $l9);
$l4 = __add64($l4, -1);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
}
}
