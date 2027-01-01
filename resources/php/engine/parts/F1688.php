<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1688 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
namespace\__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 208);
$l16 = (namespace\__loadI64($l1 + 8));
if ((($l16 === 0))) { goto B20; }
namespace\__storeI64($l1 + 8, 0);
$l17 = (namespace\__loadI32($l1));
namespace\__storeI64($l1, 0);
$l18 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
if (((($l9 & 1) === 0))) { goto B33; }
$l19 = ((namespace\__u64tof($l3)) + (-1.0)) - (namespace\__u64tof($l2));
goto B32;
B33:
$l19 = namespace\__u64tof($l2);
B32:
$l20 = (namespace\__loadI64($l13));
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l20;
$l22 = $l8 + (0.5);
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
$l24 = $l6 + (($l4 + $l5) * $l19);
$l25 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l26 = (int)(($l25 === 0));
$l27 = ((($l15 + 320) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l12));
$l5 = (namespace\__loadF64($l11));
$l28 = $l10 & 1;
$l2 = $l16;
$l10 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B63; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 528) & 0xFFFFFFFF, $l10, 104);
if ((($l18 !== 0))) { goto B67; }
F331::run(($l15 + 528) & 0xFFFFFFFF);
B67:
namespace\__copy($__bloodpdfEngineM, ($l15 + 632) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
$l20 = (namespace\__loadI64($l0 + 264));
$l9 = (namespace\__loadI32($l15 + 716));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B62; }
$l19 = (namespace\__loadF64($l15 + 656));
if ((((namespace\__loadI64($l15 + 672)) === 0))) { goto B82; }
$l9 = (namespace\__loadI32($l15 + 664));
$t17 = namespace\__loadF64($l9 + 8);
$t18 = namespace\__loadF64($l9 + 24);
$t19 = namespace\__loadF64($l15 + 640);
$l29 = ($t17 + $t18) - $t19;
goto B81;
B82:
$t20 = namespace\__loadI32($l0 + 256);
$t21 = namespace\__loadI32($l0 + 2128);
$t22 = namespace\__loadI64($l0 + 2136);
$l29 = (F1686::run(($l15 + 528) & 0xFFFFFFFF, ($t20 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t21, $t22));
B81:
if (($l28)) { goto B100; }
if (($l26)) { goto B61; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B60; }
B100:
if (((((int)(($l19 > $l22))) === 0))) { goto B60; }
if (((((int)(($l29 <= $l22))) === 0))) { goto B60; }
$t29 = namespace\__loadI32($l0 + 256);
if (((((F1685::run(($l15 + 528) & 0xFFFFFFFF, $t29, $l20)) & 1) === 0))) { goto B60; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
F1689::run(($l15 + 320) & 0xFFFFFFFF, $l0, ($l15 + 8) & 0xFFFFFFFF, $l8);
namespace\__copy($__bloodpdfEngineM, ($l15 + 216) & 0xFFFFFFFF, ($l15 + 320) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 104);
namespace\__copy($__bloodpdfEngineM, ($l15 + 112) & 0xFFFFFFFF, $l27, 104);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 104);
$l19 = (namespace\__loadF64($l15 + 216));
$t33 = namespace\__loadF64($l15 + 224);
F113::run($l0, ($l15 + 216) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t33);
$t34 = namespace\__loadF64($l15 + 240);
$l19 = $l7 + $t34;
if ((($l5 > $l19))) { goto B126; }
if ((($l19 != $l19))) { goto B126; }
if ((($l5 == $l19))) { goto B133; }
$l5 = $l19;
goto B126;
B133:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B126:
namespace\__storeF64($l11, $l5);
$l19 = $l5 - $l7;
if ((($l4 > $l19))) { goto B142; }
if ((($l19 != $l19))) { goto B142; }
if ((($l4 == $l19))) { goto B148; }
$l4 = $l19;
goto B142;
B148:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B142:
namespace\__storeI64($l13, $l21);
namespace\__storeF64($l12, $l4);
namespace\f114($l14, ($l15 + 216) & 0xFFFFFFFF);
namespace\f114($l1, ($l15 + 112) & 0xFFFFFFFF);
goto B59;
B63:
$l2 = (namespace\__loadI64(0 + 1298840));
$l20 = $l2 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)))) | ($l2 & -4294967296));
namespace\f154($l17, ($l17) ? ((($l18 === 0)) ? $l16 : 0) : $l16, $l18);
namespace\__storeI6432(0 + 1298840, $l2);
goto B20;
B62:
namespace\f48(1623540528, 29);
namespace\__trap();
B61:
namespace\f45(1623540528, 69);
namespace\__trap();
B60:
$t42 = namespace\__loadI32($l15 + 720);
F111::run(($l15 + 8) & 0xFFFFFFFF, $t42, $l23);
$l19 = (namespace\__loadF64($l15 + 632));
$t44 = namespace\__loadF64($l15 + 640);
F113::run($l0, ($l15 + 632) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t44);
$t45 = namespace\__loadF64($l15 + 656);
$l29 = $l7 + $t45;
$l19 = (namespace\__loadF64($l15 + 24));
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B185; }
if ((($l19 != (0.0)))) { goto B184; }
B185:
$l19 = 0.0;
B184:
$l19 = $l29 + $l19;
if ((($l5 > $l19))) { goto B195; }
if ((($l19 != $l19))) { goto B195; }
if ((($l5 == $l19))) { goto B201; }
$l5 = $l19;
goto B195;
B201:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B195:
namespace\__storeF64($l11, $l5);
$l19 = $l5 - $l7;
if ((($l4 > $l19))) { goto B210; }
if ((($l19 != $l19))) { goto B210; }
if ((($l4 == $l19))) { goto B216; }
$l4 = $l19;
goto B210;
B216:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B210:
namespace\__storeI64($l13, $l21);
namespace\__storeF64($l12, $l4);
namespace\f114($l14, ($l15 + 632) & 0xFFFFFFFF);
B59:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
B20:
$__bloodpdfEngineG0 = ($l15 + 736) & 0xFFFFFFFF;
}
}
