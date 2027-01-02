<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1014 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l14 = $l3;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B16; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l16 = ($l15 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l18 = $l17;
if (($addr = $l16 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\ord($__bloodpdfEngineM[$addr]));
if (($l19 & 1)) { goto B32; }
$l20 = 0;
if (($addr = $l1 + 228) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l17 === $t6))) { goto B31; }
B32:
if (($addr = $l0 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l3 !== $t8));
B31:
$l21 = $l19 ^ 1;
if (($addr = $l16 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l16 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l16 = 1;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l18 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B14; }
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = namespace\__add64(((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t15), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B60; }
$t17 = ($l24 & 0xFFFFFFFF);
if ($t17 === 0) { goto B73; } elseif ($t17 === 1) { goto B72; } else { goto B73; }
B73:
$t18 = namespace\__loadI32($l16);
if (((namespace\f21((($l18 < -6917529027641081856)) ? $l16 : $t18, 1050622, 5)))) { goto B60; }
goto B15;
B72:
$t21 = namespace\__loadI32($l16);
if ((((namespace\f21((($l18 < -6917529027641081856)) ? $l16 : $t21, 1054757, 6)) === 0))) { goto B15; }
B60:
$l16 = 1;
goto B14;
B16:
namespace\f48(408105967, 4);
namespace\__trap();
B15:
$l16 = 0;
B14:
$l19 = 4294967295;
if (($addr = $l2 + 460) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
if (((($l20 & (($l7 & ($l16 & $t24)) & $l21)) !== 1))) { goto B103; }
if (($addr = $l1 + 230) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t26 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l17 === $t26))) { goto B103; }
$l16 = 1;
if (($addr = $l1 + 236) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B113; }
$l16 = 0;
$t30 = namespace\__loadI3216U($l1 + 232);
if ((($l17 === $t30))) { goto B113; }
$t32 = namespace\__loadI3216U($l1 + 234);
$l16 = (int)(($l17 !== $t32));
B113:
if ((($l4 === $l3))) { goto B103; }
if ((($l4 === 4294967295))) { goto B103; }
if ((($l16 === 0))) { goto B103; }
$l18 = $l4;
if ((!(($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B102; }
$l19 = 4294967295;
$l16 = ($l15 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B103; }
if (($addr = $l16 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B103; }
if (($addr = $l16 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$t43 = $l22;
if ($t43 === 0) { goto B150; } elseif ($t43 === 1) { goto B151; } else { goto B103; }
B151:
$l19 = 4294967295;
if (($addr = $l1 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 === 4294967295))) { goto B103; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l23 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN)))) { goto B103; }
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l23 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l7))) { goto B103; }
$l24 = (namespace\__loadI6432U($l21 + 4));
$t52 = namespace\__loadI6432U($l21 + 8);
$l25 = (\is_int($v64 = $l24 + $t52) ? $v64 : namespace\__add64($l24, $t52));
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((namespace\__ltu64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t54), $l25))) { goto B150; }
namespace\__storeI64($l12 + 16, $l25);
namespace\__storeI64($l12 + 8, $l24);
B150:
namespace\__storeI3216($l12 + 28, $l20);
namespace\__storeI32($l12 + 24, $l16);
namespace\__storeI328($l12 + 30, 1);
if (($addr = $l2 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B189; }
$l7 = 0;
$l19 = 0;
$l13 = (namespace\__loadI64($l1 + 8));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B196; }
$l19 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B196:
if ((!(($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B205; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B205:
$l3 = ((($l7 << (1 & 31)) & 0xFFFFFFFF) & 2) | ($l19 & 1);
namespace\__storeI328($l12 + 31, $l3);
if ((((namespace\__loadI328U($l2 + 461)) !== 1))) { goto B189; }
if ((($l19 === 1))) { goto B217; }
if ((($l7 !== 1))) { goto B189; }
B217:
$l3 = (($l19 === 1)) ? ($l3 | 4) : $l3;
namespace\__storeI328($l12 + 31, (($l7 === 1)) ? ($l3 | 8) : $l3);
B189:
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B101; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l14 < -6917529027641081856));
$l14 = ($l3) ? (((($l14 >> 56) & 255)) & 31) : $t73;
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B101; }
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? (($l0 + 192) & 0xFFFFFFFF) : $t75;
if ((($l13 === $l14))) { goto B246; }
$t77 = namespace\__loadI328S((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t77 >= 0x80000000 ? $t77 - 0x100000000 : $t77) <= namespace\__s32(4294967231)))) { goto B100; }
B246:
if ((($l18 === $l14))) { goto B253; }
$t80 = namespace\__loadI328S((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t80 >= 0x80000000 ? $t80 - 0x100000000 : $t80) <= namespace\__s32(4294967231)))) { goto B99; }
B253:
if (($addr = $l12 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
$l14 = (\is_int($v64 = $l18 - $l13) ? $v64 : namespace\__sub64($l18, $l13));
$l2 = ($l14 & 0xFFFFFFFF);
$l3 = namespace\__mul32(((namespace\__mul32(((namespace\__mul32(((namespace\__mul32(($l16 ^ (namespace\__mul32(($l6 ^ 37), 51))), 51)) ^ $l5), 51)) ^ $l7), 51)) ^ $l2), 51);
$l1 = ($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (int)(($l18 === $l13));
if (($l21)) { goto B267; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = namespace\__loadI328U((((($l1 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l3 = namespace\__mul32(((namespace\__mul32(($l3 ^ $t84), 51)) ^ $t85), 51);
B267:
$l0 = $l3 & 63;
$l18 = $l0;
namespace\__storeI64($l12, $l18);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B98; }
$l19 = 4294967295;
$l0 = (namespace\__loadI32((($l8 + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l0 === 4294967295))) { goto B103; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B97; }
$l0 = ($l10 + ((($l0 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l6))) { goto B103; }
if (($addr = $l0 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l16))) { goto B103; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l5))) { goto B103; }
if (($addr = $l0 + 40) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) !== $l17))) { goto B103; }
if (($addr = $l0 + 42) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) !== ($l20 & 65535)))) { goto B103; }
if (($addr = $l0 + 44) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== $l7))) { goto B103; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l18 < -6917529027641081856));
if ((((($l3) ? (((($l18 >> 56) & 255)) & 31) : $t103) !== $l14))) { goto B103; }
if (($l21)) { goto B321; }
$t106 = namespace\__loadI32($l0);
if (((namespace\f21(($l3) ? $l0 : $t106, $l1, $l2)))) { goto B103; }
B321:
if (($addr = $l0 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
B103:
$s0 = $l19;
return $s0;
B102:
namespace\f48(408105967, 94);
namespace\__trap();
B101:
namespace\f48(408105967, 268);
namespace\__trap();
B100:
namespace\f52(408105967, 268);
namespace\__trap();
B99:
namespace\f52(408105967, 268);
namespace\__trap();
B98:
namespace\f48(408105967, 288);
namespace\__trap();
B97:
namespace\f48(408105967, 297);
namespace\__trap();
}
}
