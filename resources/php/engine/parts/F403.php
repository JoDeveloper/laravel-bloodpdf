<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F403 {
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
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (((namespace\__loadI328U($l0 + 865)))) { goto B17; }
$l2 = (namespace\__loadI64($l0 + 464));
if ((($l2 === 0))) { goto B16; }
$l3 = ($l0 + 712) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 832));
namespace\__storeI64($l0 + 464, 0);
$l6 = (namespace\__loadI32($l0 + 456));
namespace\__storeI64($l0 + 456, 0);
$l7 = (namespace\__loadI64($l0 + 472));
namespace\__storeI64($l0 + 472, 0);
$l8 = $l6;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l9))) { goto B44; }
namespace\__storeI64($l1 + 24, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l8)));
if ((($l7 !== 0))) { goto B55; }
F254::run($l1);
B55:
$t13 = namespace\__loadI64($l0 + 696);
$l10 = (\is_int($v64 = $l5 + $t13) ? $v64 : namespace\__add64($l5, $t13));
if (((($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B43; }
$l11 = (namespace\__loadI64($l1 + 8));
$l12 = (\is_int($v64 = $l10 + $l11) ? $v64 : namespace\__add64($l10, $l11));
if (((($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B42; }
if (((($l12 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B41; }
F408::run($l1);
$l10 = (namespace\__loadI64(0 + 1299352));
$l5 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)))) | ($l10 & -4294967296));
if ((($l6 === 0))) { goto B38; }
if ((($l7 === 0))) { goto B38; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l8 = ($l8 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B84; }
$l2 = 0;
goto B38;
B84:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
F408::run($l8);
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
B44:
$l9 = (namespace\__loadI64(0 + 1299352));
$l5 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)))) | ($l9 & -4294967296));
F732::run($l6, ($l6) ? ((($l7 === 0)) ? $l2 : 0) : $l2, $l7);
namespace\__storeI6432(0 + 1299352, $l9);
goto B16;
B43:
namespace\f45(55072772, 19);
namespace\__trap();
B42:
namespace\f45(55072772, 18);
namespace\__trap();
B41:
$t23 = namespace\__loadI32($l1 + 24);
F2326::run($l4, $l5, $l3, $t23);
$t24 = namespace\__loadI32($l1);
namespace\f205($l4, (($l11 === 0)) ? 1299584 : $t24, $l11);
F408::run($l1);
namespace\f94($l4, 1095038, 8);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
B38:
F732::run($l6, $l2, $l7);
namespace\__storeI6432(0 + 1299352, $l5);
B17:
namespace\__storeI328($l0 + 865, 1);
$t25 = namespace\__loadI32($l0 + 456);
$t26 = namespace\__loadI64($l0 + 464);
$t27 = namespace\__loadI64($l0 + 472);
F732::run($t25, $t26, $t27);
namespace\__zero24($l0 + 456);
B16:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
