<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F107 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadF64($l2 + 192));
$l13 = $l5 + $l12;
$l5 = $l4 + $l13;
if (((((int)(($l12 > (0.01)))) === 0))) { goto B15; }
if (((((int)(($l13 >= ($l12 + (-0.01))))) === 0))) { goto B15; }
$l14 = (namespace\__loadI64($l3 + 16));
$t4 = namespace\__loadI64($l3 + 8);
$l15 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t4;
if ((($l15 === 0))) { goto B15; }
$t6 = namespace\__loadF64($l6 + 24);
$t7 = namespace\__loadF64($l6 + 32);
$l13 = $t6 + $t7;
$l16 = namespace\__sat_s64((\ceil(((namespace\__fdiv(($l13 - $l5), $l12)) + (-1.0E-6)))));
$l17 = namespace\__sat_s64((\floor(((namespace\__fdiv(($l13 - $l4), $l12)) + (1.0E-6)))));
$t8 = (int)(($l16 > 0));
$l16 = (\is_int($v64 = $l17 - $l16) ? $v64 : namespace\__sub64($l17, $l16));
if ((($t8 !== ((int)(($l16 < $l17)))))) { goto B14; }
if ((($l16 < 1))) { goto B15; }
namespace\__storeI64($l11 + 140, 0);
namespace\__storeI32($l11 + 136, 1098293);
namespace\__storeI64($l11 + 148, 0);
namespace\__storeI32($l11 + 156, 0);
$t11 = namespace\__loadI32($l3);
$l3 = (($l14 < -6917529027641081856)) ? $l3 : $t11;
$l16 = ((($l16 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l16 : 512;
$l14 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B45; }
F88::run(($l11 + 136) & 0xFFFFFFFF, $l3, $l15, 874514371);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
continue 1;
}
B45:
namespace\__storeI328($l11 + 132, 0);
namespace\__storeI32($l11 + 112, 4294967295);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI64($l11 + 24, 0);
namespace\__storeI64($l11 + 32, 0);
namespace\__storeI328($l11 + 133, (int)(($l8 !== 0)));
namespace\__storeI32($l11 + 116, (namespace\__loadI32($l2 + 316)));
namespace\__storeI32($l11 + 120, (namespace\__loadI32($l2 + 328)));
$l4 = (namespace\__loadF64($l2 + 216));
namespace\__storeF64($l11 + 40, $l4);
$l18 = (namespace\__loadF64($l2 + 224));
namespace\__storeF64($l11 + 48, (($l18 > (0.0))) ? $l18 : $l4);
$l4 = (namespace\__loadF64($l2 + 304));
$l18 = (namespace\__loadF64($l2 + 296));
namespace\__storeF64($l11 + 88, $l12 * (namespace\__u64tof($l16)));
namespace\__storeF64($l11 + 96, $l18);
namespace\__storeF64($l11 + 104, $l4);
namespace\__storeI64($l11 + 124, -1);
namespace\__storeF64($l11 + 80, (namespace\__loadF64($l2 + 256)));
namespace\__storeF64($l11 + 72, (namespace\__loadF64($l2 + 248)));
namespace\__storeF64($l11 + 64, (namespace\__loadF64($l2 + 240)));
namespace\__storeF64($l11 + 56, (namespace\__loadF64($l2 + 232)));
$t23 = namespace\__loadI32($l2 + 324);
$t24 = namespace\__loadI32($l2 + 312);
$t25 = F108::run($l0, $l1, $t23, ($l11 + 136) & 0xFFFFFFFF, 1245920, ($l2 + 72) & 0xFFFFFFFF, $t24, ($l2 + 144) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF, $l13 - ($l12 * ((float)$l17)), $l6, $l7, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 152)) < 1))) { goto B15; }
namespace\f64(($l11 + 136) & 0xFFFFFFFF);
B15:
$__bloodpdfEngineG0 = ($l11 + 160) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
B14:
namespace\f45(437257185, 56);
namespace\__trap();
}
}
