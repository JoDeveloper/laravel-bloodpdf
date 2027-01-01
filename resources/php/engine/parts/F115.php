<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F115 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadF64($l2 + 192));
$l13 = $l5 + $l12;
$l5 = $l4 + $l13;
if (((((int)(($l12 > (0.01)))) === 0))) { goto B21; }
if (((((int)(($l13 >= ($l12 + (-0.01))))) === 0))) { goto B21; }
$l14 = (namespace\__loadI64($l3 + 16));
$t4 = namespace\__loadI64($l3 + 8);
$l15 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t4;
if ((($l15 === 0))) { goto B21; }
$t6 = namespace\__loadF64($l6 + 24);
$t7 = namespace\__loadF64($l6 + 32);
$l13 = $t6 + $t7;
$l16 = namespace\__sat_s64((\floor(((namespace\__fdiv(($l13 - $l4), $l12)) + (1.0E-6)))));
$l17 = namespace\__sat_s64((\ceil(((namespace\__fdiv(($l13 - $l5), $l12)) + (-1.0E-6)))));
$t8 = (int)(($l16 < $l17));
$l17 = (\is_int($v64 = $l16 - $l17) ? $v64 : namespace\__sub64($l16, $l17));
if ((($t8 !== ((int)(($l17 < 0)))))) { goto B20; }
if ((($l17 < 1))) { goto B21; }
namespace\__storeI64($l11 + 140, 0);
namespace\__storeI32($l11 + 136, 1097744);
namespace\__storeI64($l11 + 148, 0);
namespace\__storeI32($l11 + 156, 0);
$t11 = namespace\__loadI32($l3);
$l3 = (($l14 < -6917529027641081856)) ? $l3 : $t11;
$l17 = ((($l17 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l17 : 512;
$l14 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B51; }
F92::run(($l11 + 136) & 0xFFFFFFFF, $l3, $l15, 874514371);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
continue 1;
}
B51:
namespace\__storeI328($l11 + 128, 0);
namespace\__storeI32($l11 + 112, 4294967295);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI64($l11 + 24, 0);
namespace\__storeI64($l11 + 32, 0);
namespace\__storeI328($l11 + 129, (int)(($l8 !== 0)));
namespace\__storeI32($l11 + 116, (namespace\__loadI32($l2 + 328)));
$l4 = (namespace\__loadF64($l2 + 224));
$l18 = (namespace\__loadF64($l2 + 216));
$l19 = (namespace\__loadF64($l2 + 232));
$l20 = (namespace\__loadF64($l2 + 240));
$l21 = (namespace\__loadF64($l2 + 248));
$l22 = (namespace\__loadF64($l2 + 256));
$l23 = (namespace\__loadF64($l2 + 296));
$l24 = (namespace\__loadF64($l2 + 304));
namespace\__storeI64($l11 + 120, -1);
namespace\__storeF64($l11 + 104, $l24);
namespace\__storeF64($l11 + 96, $l23);
namespace\__storeF64($l11 + 88, $l12 * (namespace\__u64tof($l17)));
namespace\__storeF64($l11 + 80, $l22);
namespace\__storeF64($l11 + 72, $l21);
namespace\__storeF64($l11 + 64, $l20);
namespace\__storeF64($l11 + 56, $l19);
namespace\__storeF64($l11 + 40, $l18);
namespace\__storeF64($l11 + 48, (($l4 > (0.0))) ? $l4 : $l18);
$t22 = namespace\__loadI32($l2 + 324);
$t23 = namespace\__loadI32($l2 + 312);
$t24 = F116::run($l0, $l1, $t22, ($l11 + 136) & 0xFFFFFFFF, 1245360, ($l2 + 72) & 0xFFFFFFFF, $t23, ($l2 + 144) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF, $l13 - ($l12 * ((float)$l16)), $l6, $l7, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 152)) < 1))) { goto B21; }
namespace\f64(($l11 + 136) & 0xFFFFFFFF);
B21:
$__bloodpdfEngineG0 = ($l11 + 160) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
B20:
namespace\f45(437257185, 56);
namespace\__trap();
}
}
