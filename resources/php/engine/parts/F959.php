<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F959 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B16; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
namespace\__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($t3 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F559::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $t4, $t5, $t6, ($l3 + 56) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 === 0))) { goto B47; }
$l8 = (namespace\__loadI32($l3 + 12));
$l9 = (F148::run($l2, ($l0 + 3080) & 0xFFFFFFFF));
$l10 = (namespace\__loadI64($l0 + 3088));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B15; }
$l11 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B63; }
namespace\__store24($l3 + 152, 0, $l10, $l11);
namespace\f149(($l3 + 152) & 0xFFFFFFFF, $l10, $l10, 268249465);
$l11 = (namespace\__loadI32($l3 + 152));
$l10 = (namespace\__loadI64($l3 + 160));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l3 + 168)), $l10, $l11);
B63:
$l2 = ($l3 + 36) & 0xFFFFFFFF;
$l0 = ($l11 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l11 = ($l0 + 192) & 0xFFFFFFFF;
$t23 = namespace\__loadI32($l11);
$l12 = ($l0 + 200) & 0xFFFFFFFF;
$t24 = namespace\__loadI64($l12);
$l13 = ($l0 + 208) & 0xFFFFFFFF;
$t25 = namespace\__loadI64($l13);
F560::run($t23, $t24, $t25);
namespace\__storeI64($l13, $l6);
namespace\__storeI64($l12, $l7);
namespace\__storeI32((($l0 + 196) & 0xFFFFFFFF), $l8);
namespace\__storeI32($l11, $l1);
$l1 = ($l0 + 232) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1)) === 0))) { goto B95; }
namespace\f85((namespace\__loadI6432U((($l0 + 216) & 0xFFFFFFFF))));
B95:
namespace\__storeI32((($l0 + 216) & 0xFFFFFFFF), $l4);
$t29 = namespace\__loadI64($l2);
namespace\__storeI64((($l0 + 220) & 0xFFFFFFFF), $t29);
$t30 = namespace\__loadI32($l2 + 8);
namespace\__storeI32((($l0 + 228) & 0xFFFFFFFF), $t30);
namespace\__storeI64($l1, $l5);
goto B46;
B47:
if ((($l5 === 0))) { goto B111; }
namespace\f85($l4);
B111:
F560::run($l1, 0, $l6);
B46:
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
B16:
namespace\f48(134124732, 1);
namespace\__trap();
B15:
namespace\f48(134124732, 31);
namespace\__trap();
}
}
