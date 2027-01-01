<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1920 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 4294967295;
$l5 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B13:
$l1 = (namespace\__loadI32($l2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 4294967295;
if ((($l4 === 4294967295))) { goto B26; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B25; }
namespace\__storeI32($l2, $l1);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B24; }
$l7 = ((namespace\__loadI32($l0 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) !== 1))) { goto B38; }
F869::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l4);
$l8 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 88, $l8);
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 24)));
F1742::run($l3, ($l3 + 72) & 0xFFFFFFFF);
namespace\__storeI32($l3 + 52, 0);
$l9 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 64, $l9);
$l10 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 56, $l10);
$l11 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 48, $l11);
if ((($l8 < 1))) { goto B63; }
namespace\f64(($l3 + 72) & 0xFFFFFFFF);
B63:
$l6 = 1;
$l12 = (int)(($l9 < -6917529027641081856));
if ((((($l12) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 13))) { goto B69; }
$l6 = (int)(((namespace\f21(($l12) ? (($l3 + 48) & 0xFFFFFFFF) : $l11, 1052269, 13)) !== 0));
B69:
if ((($l9 < 1))) { goto B76; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B76:
if ((($l6 === 0))) { goto B38; }
$l6 = $l4;
if (((F1899::run($l0, $l4)) & 1)) { goto B26; }
B38:
$l4 = (namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF)));
continue 1;
}
B26:
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
B25:
namespace\f45(1703600517, 13);
namespace\__trap();
B24:
namespace\f48(1703600517, 20);
namespace\__trap();
}
}
