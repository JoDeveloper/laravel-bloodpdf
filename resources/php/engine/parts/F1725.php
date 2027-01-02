<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1725 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((($l8 >= 256))) { goto B28; }
$l10 = 0;
if ((($l1 !== 0))) { goto B33; }
$l11 = 0;
goto B32;
B33:
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (int)(((\ord($__bloodpdfEngineM[$addr])) === 11));
$l10 = ($l11) ? $t2 : 0;
B32:
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ((($l9 + 96) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l15 = ($l5 + 216) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = $l16;
if ((($l17 === $l1))) { goto B28; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l0 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l18 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B61; }
$l16 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F1259::run($l18, $l8)) & 1)) { continue 1; }
$l19 = (F2386::run($l18, $l8));
if (($addr = $l8 + 3065) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B79; }
if (($addr = $l18 + 107) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 4)) { goto B79; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l20 <= (0.0)))) { goto B79; }
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l21 <= (0.0)))) { goto B79; }
if (($addr = $l8 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l22 > $l23))) { goto B98; }
if ((($l23 != $l23))) { goto B98; }
if ((($l22 == $l23))) { goto B109; }
$l22 = $l23;
goto B98;
B109:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B98:
if (($addr = $l8 + 2768) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l23 > $l24))) { goto B117; }
if ((($l24 != $l24))) { goto B117; }
if ((($l23 == $l24))) { goto B128; }
$l23 = $l24;
goto B117;
B128:
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B117:
if ((($l22 > $l23))) { goto B136; }
if ((($l23 != $l23))) { goto B136; }
if ((($l22 == $l23))) { goto B141; }
$l22 = $l23;
goto B136;
B141:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B136:
if (((namespace\__loadI328U((($l8 + 3051) & 0xFFFFFFFF))))) { goto B149; }
if ((($l22 <= (0.0)))) { goto B153; }
if (((((((namespace\__loadI328U($l18 + 106)) + 4294967289) & 0xFFFFFFFF) & 255) > 3))) { goto B149; }
B153:
if ((((namespace\__loadI64((($l8 + 1816) & 0xFFFFFFFF))) !== 0))) { goto B149; }
$l25 = (namespace\__loadI64((($l8 + 2544) & 0xFFFFFFFF)));
$t42 = namespace\__loadI64((($l8 + 2536) & 0xFFFFFFFF));
if (((((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t42) !== 0))) { goto B149; }
if (($addr = $l8 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B149; }
if (($addr = $l8 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B149; }
if (($addr = $l8 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B149; }
if ((((namespace\__loadI64((($l8 + 2560) & 0xFFFFFFFF))) !== 0))) { goto B149; }
if (($addr = $l18 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l26 === 4294967295))) { goto B79; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B79; }
if ((((namespace\__loadI64((((($l3 + ((($l26 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF))) === 0))) { goto B79; }
B149:
$l23 = 0.0;
if ((((namespace\__loadI328U($l18 + 106)) !== 11))) { goto B195; }
$l23 = ((namespace\__loadI328U($l8 + 3103))) ? ($l22 * (0.5)) : (0.0);
B195:
$l27 = (namespace\__loadI64($l8 + 1816));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = ((namespace\__mul32((($l25 & 0xFFFFFFFF)), 40)) + 36) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l25))) { goto B208; }
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l28 = (namespace\__loadI32($l8 + 1808));
$l29 = ($l28 + $l26) & 0xFFFFFFFF;
$l30 = ($l26 + 40) & 0xFFFFFFFF;
$l26 = $l30;
if (((namespace\__loadI328U($l29)) & 1)) { continue 1; }
break;
}
$l26 = ((($l28 + $l30) & 0xFFFFFFFF) + 4294967220) & 0xFFFFFFFF;
$l22 = \abs((namespace\__loadF64($l26)));
$l24 = (namespace\__loadF64($l26 + 8));
$l31 = \abs($l24);
if ((($l22 > $l31))) { goto B224; }
if ((($l24 != $l24))) { goto B224; }
if ((($l22 == $l31))) { goto B235; }
$l22 = $l31;
goto B224;
B235:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B224:
$t70 = namespace\__loadF64($l26 + 16);
$t71 = namespace\__loadF64($l26 + 24);
$l22 = $t70 + ($t71 + $l22);
if ((($l23 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
$l23 = (($l23 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l22;
continue 1;
B208:
break;
}
$l22 = $l23 + $l23;
namespace\__storeF64($l9 + 232, $l21 + $l22);
namespace\__storeF64($l9 + 224, $l20 + $l22);
namespace\__storeF64($l9 + 216, (namespace\__loadF64($l18 + 8)) - $l23);
namespace\__storeF64($l9 + 208, (namespace\__loadF64($l18)) - $l23);
if (((($l19 & 1) === 0))) { goto B262; }
F2427::run($l7, ($l9 + 208) & 0xFFFFFFFF);
goto B79;
B262:
if ((($l10 !== 0))) { goto B269; }
$t78 = namespace\__loadI32($l7);
$l25 = (namespace\__loadI64($l7 + 8));
$t80 = namespace\__loadF64($l7 + 24);
if (((F2428::run($t78, $l25, ($l9 + 208) & 0xFFFFFFFF, 0, $l25, $t80)) & 1)) { goto B268; }
goto B79;
B269:
$l29 = 1;
$l8 = (namespace\__loadI32($l7));
$t84 = namespace\__loadI64($l7 + 8);
if (((F2428::run($l8, $t84, ($l9 + 208) & 0xFFFFFFFF, 0, $l10, $l14)) & 1)) { goto B27; }
$l25 = (namespace\__loadI64($l7 + 8));
$t88 = namespace\__loadF64($l7 + 24);
if (((((F2428::run($l8, $l25, ($l9 + 208) & 0xFFFFFFFF, $l10, $l25, $t88)) & 1) === 0))) { goto B79; }
B268:
if ((($l11 === 0))) { goto B58; }
$l25 = 0;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l25))) { goto B60; }
$l26 = (F1887::run($l8, $l2, $l3, $l4));
if ((($l17 === $l25))) { goto B305; }
$l8 = ($l8 + 112) & 0xFFFFFFFF;
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if (($l26 & 1)) { continue 1; }
B305:
break;
}
$l29 = 1;
if (((($l26 & 1) === 0))) { goto B27; }
B79:
$l8 = $l18;
if (($addr = $l18 + 106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t98 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967284) & 0xFFFFFFFF;
if ($t98 === 0) { goto B322; } elseif ($t98 === 1) { goto B321; } else { goto B320; }
B322:
namespace\__storeF64($l9 + 48, (namespace\__loadF64($l18 + 16)));
namespace\__storeF64($l9 + 40, (namespace\__loadF64($l18 + 8)));
namespace\__storeF64($l9 + 32, (namespace\__loadF64($l18)));
namespace\__storeF64($l9 + 56, (namespace\__loadF64($l18 + 24)) + (0.5));
$l8 = ($l9 + 32) & 0xFFFFFFFF;
B321:
F2427::run($l7, $l8);
B320:
$l25 = (namespace\__loadI6416U($l18 + 104));
$l17 = (namespace\__loadI6432U($l18 + 100));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B344; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l17 ^ \PHP_INT_MIN) < ($t106 ^ \PHP_INT_MIN)))) { goto B344; }
F1224::run(($l9 + 176) & 0xFFFFFFFF, $l5, $l17);
if (($addr = $l9 + 206) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B358; }
if (($addr = $l7 + 50) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) & 65535) !== ($l8 & 65535)))) { goto B358; }
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
goto B357;
B358:
F137::run(($l9 + 156) & 0xFFFFFFFF, $l5, $l8);
namespace\__storeI3216($l7 + 50, $l8);
namespace\__storeI3216($l7 + 48, 1);
$l8 = (namespace\__loadI3216U($l9 + 164));
$l22 = (namespace\__loadF32($l9 + 156));
$l23 = (F110::run($l6, $l8, $l22));
namespace\__storeF64($l7 + 32, $l23);
$l22 = (F111::run($l6, $l8, $l22));
namespace\__storeF64($l7 + 40, $l22);
B357:
namespace\__storeF64($l9 + 24, $l23 - $l22);
namespace\__storeF64($l9 + 16, (namespace\__loadF32($l9 + 188)));
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeF64($l9 + 8, (\unpack('e', $__bloodpdfEngineM, $addr)[1]) - $l23);
namespace\__storeF64($l9, (namespace\__loadF32($l9 + 184)));
F2427::run($l7, $l9);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
continue 1;
}
B344:
$l17 = (namespace\__loadI64((($l18 + 40) & 0xFFFFFFFF)));
if ((($l17 === 0))) { continue 1; }
if (($addr = $l18 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l19 & 1) === 0))) { goto B59; }
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__zero24($l9 + 96);
namespace\__storeI64($l9 + 120, -4436860832214679552);
if (((((F1725::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, ($l9 + 96) & 0xFFFFFFFF, $l12)) & 1) === 0))) { goto B419; }
$t128 = namespace\__loadI32($l9 + 96);
$t129 = namespace\__loadI64($l9 + 112);
F1726::run($t128, $t129);
goto B58;
B419:
$l17 = (namespace\__loadI64($l9 + 104));
$l18 = (namespace\__loadI32($l9 + 96));
$l8 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B433; }
namespace\__storeI64($l9 + 88, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l9 + 80, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l9 + 72, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l9 + 64, (namespace\__loadI64($l8)));
F2427::run($l7, ($l9 + 64) & 0xFFFFFFFF);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
B433:
$t137 = namespace\__loadI64($l9 + 112);
F1726::run($l18, $t137);
continue 1;
B61:
namespace\f48(1161508915, 39);
namespace\__trap();
B60:
namespace\f48(498211994, 10);
namespace\__trap();
B59:
$l29 = 1;
if (((F1725::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, $l7, $l12)) & 1)) { goto B27; }
continue 1;
B58:
break;
}
$l29 = 1;
goto B27;
B28:
$l29 = 0;
B27:
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
return $l29;
}
}
