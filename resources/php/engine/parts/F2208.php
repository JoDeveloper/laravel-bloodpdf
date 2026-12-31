<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2208 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l3 === 40);
if ($t0) { break 2; }
__storeI32((((($l2 + 40) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), 0);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = 0;
$l5 = \unpack('q', \pack('e', $l1))[1];
$l6 = (__shru64($l5, 52)) & 2047;
$l7 = (__ltu64(1108, $l6)) ? (__shru64((__add64($l6, -1077)), 5)) : 0;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ((($l8 << (2 & 31)) & 0xFFFFFFFF) + 428584) & 0xFFFFFFFF;
$l10 = $l5 & 4294967295;
$l3 = 36;
$l11 = 8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l11 === 0);
if ($t1) { break 2; }
$t2 = __loadI6432U((((($l9 + $l3) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l4 = __add64((__mul64($l10, $t2)), $l4);
__storeI6432((((($l2 + 40) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), $l4);
$l11 = __add64($l11, -1);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l4 = __shru64($l4, 32);
continue 1;
}
} while (false);
__storeI6432($l2 + 44, $l4);
$l8 = ((($l8 << (2 & 31)) & 0xFFFFFFFF) + 428584) & 0xFFFFFFFF;
$l10 = ((__shru64($l5, 32)) & 1048575) | 1048576;
$l4 = 0;
$l3 = 28;
$l11 = 8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l11 === 0);
if ($t3) { break 2; }
$l9 = ((((($l2 + 40) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t4 = __loadI6432U($l9);
$t5 = __loadI6432U((($l8 + $l3) & 0xFFFFFFFF));
$l4 = __add64((__add64($l4, $t4)), (__mul64($l10, $t5)));
__storeI6432($l9, $l4);
$l4 = __shru64($l4, 32);
$l11 = __add64($l11, -1);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI6432($l2 + 40, $l4);
$l11 = __sub64(($l7 << (5 & 63)), $l6);
$t6 = F2200::run(($l2 + 40) & 0xFFFFFFFF, __add64($l11, 1331));
$l10 = $t6;
$t7 = F2200::run(($l2 + 40) & 0xFFFFFFFF, __add64($l11, 1267));
$l4 = $t7;
$t8 = F2200::run(($l2 + 40) & 0xFFFFFFFF, __add64($l11, 1203));
$l11 = $t8;
do {
do {
$t9 = ($l4 > -1);
if ($t9) { break 1; }
F2209::run(($l2 + 24) & 0xFFFFFFFF, __sub64(((($l11 !== 0)) ? -1 : 0), $l4), __sub64(0, $l11));
$l10 = __add64($l10, 1);
$t10 = __loadF64($l2 + 32);
$l1 = -$t10;
$t11 = __loadF64($l2 + 24);
$l12 = -$t11;
break 2;
} while (false);
F2209::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l11);
$t12 = __loadF64($l2 + 16);
$l1 = $t12;
$t13 = __loadF64($l2 + 8);
$l12 = $t13;
} while (false);
__storeF64($l0 + 16, $l1);
__storeF64($l0 + 8, $l12);
__storeI64($l0, $l10 & 3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
