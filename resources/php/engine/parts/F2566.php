<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2566 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI328U($l0 + 866)) === 0))) { goto B20; }
$l2 = (namespace\__loadI32($l0 + 456));
namespace\__storeI64($l0 + 456, 0);
$l3 = (namespace\__loadI64($l0 + 464));
namespace\__storeI64($l0 + 464, 0);
$l4 = (namespace\__loadI64($l0 + 472));
namespace\__storeI64($l0 + 472, 0);
namespace\__storeI64($l1 + 64, 0);
namespace\__storeI64($l1 + 72, 0);
namespace\__storeI64($l1 + 80, 0);
$l5 = ($l0 + 280) & 0xFFFFFFFF;
$l6 = ($l2 + 24) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l0 + 656));
$l8 = (namespace\__loadI64($l0 + 648));
$l9 = (namespace\__loadI32($l0 + 640));
$l10 = (namespace\__loadI32($l0 + 480));
$l11 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l11))) { goto B48; }
$l13 = (namespace\__loadI32($l6));
$l14 = $l13;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B19; }
if ((($l7 !== 0))) { goto B58; }
namespace\__store24($l1 + 88, 0, $l8, $l9);
F2567::run(($l1 + 88) & 0xFFFFFFFF, $l8, $l8);
$l9 = (namespace\__loadI32($l1 + 88));
$l8 = (namespace\__loadI64($l1 + 96));
$l7 = (namespace\__loadI64($l1 + 104));
namespace\__store24($l0 + 640, $l7, $l8, $l9);
B58:
$l13 = ($l9 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI3216($l13 + 4, ($l11 & 0xFFFFFFFF));
namespace\__storeI32($l13, $l10);
F738::run(($l1 + 64) & 0xFFFFFFFF, $l14);
namespace\f95(($l1 + 64) & 0xFFFFFFFF, 32);
F738::run(($l1 + 64) & 0xFFFFFFFF, $l12);
namespace\f95(($l1 + 64) & 0xFFFFFFFF, 10);
$t16 = namespace\__loadI64((($l6 + 4294967280) & 0xFFFFFFFF));
$l14 = namespace\__add64(((\is_int($v64 = $t16 + $l12) ? $v64 : namespace\__add64($t16, $l12))), 1);
if (((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B18; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$l12 = $l14;
continue 1;
}
B48:
namespace\__zero24($l1 + 40);
namespace\f94(($l1 + 40) & 0xFFFFFFFF, 1094056, 17);
F738::run(($l1 + 40) & 0xFFFFFFFF, $l3);
namespace\f94(($l1 + 40) & 0xFFFFFFFF, 1092238, 8);
$t18 = namespace\__loadI64($l1 + 72);
F738::run(($l1 + 40) & 0xFFFFFFFF, $t18);
$l11 = $l3;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B104; }
namespace\__storeI64($l1 + 32, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l1 + 24, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l6)));
if ((($l4 !== 0))) { goto B117; }
F254::run(($l1 + 8) & 0xFFFFFFFF);
B117:
$t25 = namespace\__loadI32($l1 + 8);
$l12 = (namespace\__loadI64($l1 + 16));
namespace\f205(($l1 + 64) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $t25, $l12);
F408::run(($l1 + 8) & 0xFFFFFFFF);
namespace\f95(($l1 + 64) & 0xFFFFFFFF, 10);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
B104:
$l11 = (namespace\__loadI64(0 + 1299352));
$l12 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l11 & -4294967296));
F732::run($l2, ($l2) ? ((($l4 === 0)) ? $l3 : 0) : $l3, $l4);
namespace\__storeI6432(0 + 1299352, $l11);
$l6 = (namespace\__loadI32($l1 + 40));
$l11 = (namespace\__loadI64($l1 + 48));
$l13 = (namespace\__loadI32($l1 + 64));
$l12 = (namespace\__loadI64($l1 + 72));
$t32 = F409::run($l5, (($l11 === 0)) ? 1299584 : $l6, $l11, (($l12 === 0)) ? 1299584 : $l13, $l12, 1);
if ((((namespace\__loadI64($l1 + 56)) === 0))) { goto B148; }
namespace\f80($l6);
B148:
if ((((namespace\__loadI64($l1 + 80)) === 0))) { goto B20; }
namespace\f80($l13);
B20:
F403::run($l0);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
B19:
namespace\f48(1577328733, 32);
namespace\__trap();
B18:
namespace\f45(1577328733, 57);
namespace\__trap();
}
}
