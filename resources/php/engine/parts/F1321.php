<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1321 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l10 = (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4));
$l5 = ((($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l10 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l11 = $l7 * (0.5);
$l2 = ($l2 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l12 = namespace\__mul32((($l1 & 0xFFFFFFFF)), 1624);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B27; }
if ((($l3 === 0))) { goto B26; }
$l13 = (namespace\__loadI3216U((($l2 + 20) & 0xFFFFFFFF)));
if ((($l13 === 65535))) { goto B22; }
if (($l13)) { goto B36; }
$t5 = namespace\__loadI32($l2);
F1318::run($l0, $t5);
B36:
$t6 = namespace\__loadI64($l0 + 32);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B25; }
$l14 = ((namespace\__loadI32($l0 + 24)) + $l12) & 0xFFFFFFFF;
$l15 = (F277::run($l14, $l13));
if (((namespace\__loadI328U((($l2 + 24) & 0xFFFFFFFF))))) { goto B24; }
$l4 = 0;
$l10 = 0;
$t12 = namespace\__loadI3216U($l14 + 772);
if ((($l13 >= $t12))) { goto B54; }
$l16 = (namespace\__loadI3216U($l14 + 768));
if (($l16)) { goto B60; }
$l4 = 0;
goto B59;
B60:
$l17 = $l13;
$l18 = (namespace\__loadI6432U($l14 + 712));
$l19 = (namespace\__loadI32($l14 + 40));
$l20 = (namespace\__loadI64($l14 + 48));
if (((namespace\__loadI3216U($l14 + 770)))) { goto B76; }
$l4 = 0;
$l10 = 0;
$l18 = namespace\__add64(($l17 << (1 & 63)), $l18);
if ((namespace\__ltu64($l20, ((\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4)))))) { goto B54; }
$l17 = ((namespace\f257($l19, $l20, $l18)) & 65535) << (1 & 63);
$l18 = ((namespace\f257($l19, $l20, (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2)))) & 65535) << (1 & 63);
goto B75;
B76:
$l4 = 0;
$l10 = 0;
$l18 = namespace\__add64(($l17 << (2 & 63)), $l18);
if ((namespace\__ltu64($l20, ((\is_int($v64 = $l18 + 8) ? $v64 : namespace\__add64($l18, 8)))))) { goto B54; }
$l17 = (F256::run($l19, $l20, $l18));
$l18 = (F256::run($l19, $l20, (\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4))));
B75:
$l4 = 0;
if (((($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B58; }
B59:
$l10 = 0;
goto B54;
B58:
$l10 = 0;
if ((namespace\__ltu64(((\is_int($v64 = $l18 - $l17) ? $v64 : namespace\__sub64($l18, $l17))), 10))) { goto B54; }
$l4 = 0;
$l10 = 0;
$t29 = namespace\__loadI6432U($l14 + 720);
$l17 = (\is_int($v64 = $l17 + $t29) ? $v64 : namespace\__add64($l17, $t29));
if ((namespace\__ltu64($l20, ((\is_int($v64 = $l17 + 10) ? $v64 : namespace\__add64($l17, 10)))))) { goto B54; }
$t31 = F262::run($l19, $l20, (\is_int($v64 = $l17 + 2) ? $v64 : namespace\__add64($l17, 2)));
$t32 = F262::run($l19, $l20, (\is_int($v64 = $l17 + 6) ? $v64 : namespace\__add64($l17, 6)));
$l10 = \unpack('q', \pack('e', (namespace\__fdiv((((((float)namespace\__s32((namespace\__s16_32($t31 & 65535)))) + ((float)namespace\__s32((namespace\__s16_32($t32 & 65535))))) * (0.5)) * (1000.0)), ((float)$l16)))))[1];
$l4 = 1;
B54:
$l15 = $l15 & 65535;
if ((($l4 !== 1))) { goto B123; }
$l21 = \unpack('e', \pack('q', $l10))[1];
$l22 = $l11 - $l21;
$l21 = ($l15) ? $l22 : ((($l21 < (0.0))) ? $l7 : $l22);
goto B23;
B123:
$l21 = ($l15) ? (($l7 - ((float)$l15)) * (0.5)) : $l7;
goto B23;
B27:
return;
B26:
namespace\f48(2049599813, 4);
namespace\__trap();
B25:
namespace\f48(2049599813, 33);
namespace\__trap();
B24:
$l21 = (namespace\__loadF32((($l2 + 4) & 0xFFFFFFFF)));
B23:
$l13 = (F123::run($l14, $l13, 0, 65535));
namespace\__storeF32((namespace\f74($l9, 4, 4099199627)), namespace\__f32(($l8 * (namespace\__fdiv(($l6 + $l21), (1000.0))))));
$l23 = (namespace\__loadF32((($l2 + 8) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f74($l9, 4, 4099199627)), namespace\__f32(($l8 * (namespace\__fdiv($l23, (1000.0))))));
namespace\__storeF32((namespace\f74($l9, 4, 4099199627)), namespace\__f32((float)($l13 & 65535)));
B22:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 28) & 0xFFFFFFFF;
continue 1;
}
}
}
