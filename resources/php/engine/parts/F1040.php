<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1040 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI64($l0 + 216);
$l6 = (namespace\__loadI64($l2));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B9; }
F377::run(($l0 + 208) & 0xFFFFFFFF, $l6);
B9:
namespace\__storeI64($l0 + 264, (namespace\__loadI64($l2 + 8)));
F597::run($l5, $l0, $l1);
$l7 = (namespace\__loadI64($l5));
if (((($l7 & 255) !== 1))) { goto B20; }
$l7 = (($l7 >> 32) & 4294967295);
$l1 = ($l7 & 0xFFFFFFFF);
if (((namespace\__loadI328U($l2 + 24)))) { goto B31; }
$l4 = (namespace\__loadI64($l0 + 168));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B27; }
$l3 = (namespace\__loadI32($l0 + 160));
$l2 = ($l6 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 176)) !== 0))) { goto B42; }
namespace\__store24($l5 + 40, 0, $l4, $l3);
namespace\f579(($l5 + 40) & 0xFFFFFFFF, $l4, $l4, 3276675837);
$l3 = (namespace\__loadI32($l5 + 40));
$l4 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l0 + 160, (namespace\__loadI64($l5 + 56)), $l4, $l3);
B42:
namespace\__storeI32((($l3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l4 = (namespace\__loadI64($l0 + 192));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B30; }
$l3 = (namespace\__loadI32($l0 + 184));
if ((((namespace\__loadI64($l0 + 200)) !== 0))) { goto B68; }
namespace\__store24($l5 + 40, 0, $l4, $l3);
namespace\f579(($l5 + 40) & 0xFFFFFFFF, $l4, $l4, 3276675837);
$l3 = (namespace\__loadI32($l5 + 40));
$l4 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l0 + 184, (namespace\__loadI64($l5 + 56)), $l4, $l3);
B68:
namespace\__storeI32((($l3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
goto B20;
B31:
$l6 = (namespace\__loadI64($l0 + 168));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B29; }
$l8 = (namespace\__loadI32($l0 + 160));
$l9 = (namespace\__loadI32($l2 + 16));
if ((((namespace\__loadI64($l0 + 176)) !== 0))) { goto B98; }
namespace\__store24($l5 + 40, 0, $l6, $l8);
namespace\f579(($l5 + 40) & 0xFFFFFFFF, $l6, $l6, 3276675837);
$l8 = (namespace\__loadI32($l5 + 40));
$l6 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l0 + 160, (namespace\__loadI64($l5 + 56)), $l6, $l8);
B98:
namespace\__storeI32((($l8 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l6 = (namespace\__loadI64($l0 + 192));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
$l8 = (namespace\__loadI32($l0 + 184));
$l2 = (namespace\__loadI32($l2 + 20));
if ((((namespace\__loadI64($l0 + 200)) !== 0))) { goto B126; }
namespace\__store24($l5 + 40, 0, $l6, $l8);
namespace\f579(($l5 + 40) & 0xFFFFFFFF, $l6, $l6, 3276675837);
$l8 = (namespace\__loadI32($l5 + 40));
$l6 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l0 + 184, (namespace\__loadI64($l5 + 56)), $l6, $l8);
B126:
namespace\__storeI32((($l8 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
if ((($l4 !== $l2))) { goto B20; }
$l10 = (namespace\__loadI64($l0 + 216));
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l4 + $l9) ? $v64 : namespace\__add64($l4, $l9)))))) { goto B20; }
$l1 = (($l9 * 24) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l0 + 224));
$l9 = (namespace\__loadI32($l0 + 208));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B20; }
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l5 + 32, $l6);
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l3)));
if ((($l6 > 0))) { goto B169; }
if ((($l6 !== -5764607523034234880))) { goto B168; }
B169:
namespace\f115(($l5 + 16) & 0xFFFFFFFF);
B168:
if ((($l7 !== 0))) { goto B177; }
namespace\__store24($l5 + 40, 0, $l10, $l9);
F1041::run(($l5 + 40) & 0xFFFFFFFF, $l10, $l10, 3276675837);
$l9 = (namespace\__loadI32($l5 + 40));
$l10 = (namespace\__loadI64($l5 + 48));
$l7 = (namespace\__loadI64($l5 + 56));
namespace\__store24($l0 + 208, $l7, $l10, $l9);
B177:
$l2 = ($l9 + $l1) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF))) < 1))) { goto B196; }
namespace\f64($l2);
B196:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l2, (namespace\__loadI64($l5 + 16)));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B30:
namespace\f48(1638337918, 91);
namespace\__trap();
B29:
namespace\f48(1638337918, 32);
namespace\__trap();
B28:
namespace\f48(1638337918, 39);
namespace\__trap();
B27:
namespace\f48(1638337918, 83);
namespace\__trap();
B20:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
