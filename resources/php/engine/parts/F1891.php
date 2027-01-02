<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1891 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4));
$l8 = (int)((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if ((($l1 !== 0))) { goto B16; }
if (($l8)) { goto B15; }
goto B13;
B16:
if (($l8)) { goto B14; }
$l9 = 65536;
if ((!namespace\__ltu64((namespace\__divu64(65536, $l1)), $l7))) { goto B13; }
goto B12;
B15:
namespace\f45(1786421239, 15);
namespace\__trap();
B14:
namespace\f45(1786421239, 7);
namespace\__trap();
B13:
namespace\f20(($l6 + 48) & 0xFFFFFFFF, $l7, 0, $l1, 0);
if ((((namespace\__loadI64($l6 + 56)) === 0))) { goto B37; }
namespace\f45(1786421239, 14);
namespace\__trap();
B37:
$l9 = (namespace\__loadI64($l6 + 48));
$l9 = ((($l9 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))) ? $l9 : 65536;
B12:
$l10 = (namespace\__loadI64($l0 + 8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B48; }
$l7 = (namespace\__loadI64($l0 + 16));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B53; }
$t11 = namespace\__loadI6432U($l0);
$l11 = $l7 << (1 & 63);
namespace\f73(($l6 + 24) & 0xFFFFFFFF, $t11, $l10, $l7, 1, (($l7 === 0)) ? $l9 : (((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l11), 0, 1164100693);
$l7 = (namespace\__loadI64($l6 + 24));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 40)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l7);
B53:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B48; }
F1000::run($l0, 0);
$l10 = (namespace\__loadI64($l0 + 8));
continue 1;
}
B48:
$l12 = (namespace\__loadI32($l0));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l4))) { goto B85; }
$l9 = 0;
$l7 = (\is_int($v64 = $l2 + $l13) ? $v64 : namespace\__add64($l2, $l13));
namespace\f20($l6, $l7, 0, $l1, 0);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l0 = (int)((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
$l8 = (int)(((namespace\__loadI64($l6 + 8)) !== 0));
$l11 = (namespace\__loadI64($l6));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l9))) { continue 2; }
if (($l0)) { goto B84; }
if (($l8)) { goto B83; }
$l7 = (\is_int($v64 = $l3 + $l9) ? $v64 : namespace\__add64($l3, $l9));
if (((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B82; }
$l7 = (\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7));
if (((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B81; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B113; }
namespace\__storeI328((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
B113:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
break;
}
B85:
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
return;
B84:
namespace\f45(1786421239, 62);
namespace\__trap();
B83:
namespace\f45(1786421239, 61);
namespace\__trap();
B82:
namespace\f45(1786421239, 66);
namespace\__trap();
B81:
namespace\f45(1786421239, 60);
namespace\__trap();
}
}
