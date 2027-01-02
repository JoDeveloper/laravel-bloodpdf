<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F820 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l21 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l21;
$l22 = 1;
$l23 = $l5;
if (((($l11 & 1) === 0))) { goto B18; }
$t1 = namespace\__loadI64($l0 + 2872);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B17; }
$t4 = namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600);
$l22 = (int)(!(($l8 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)));
B18:
if ((($l7 > (0.0)))) { goto B28; }
if (($l22)) { goto B12; }
B28:
$t7 = namespace\__loadI64($l0 + 2872);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B16; }
$l22 = ((namespace\__loadI32($l0 + 2864)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = 0.0;
$l25 = 0.0;
if (((($l16 & 1) === 0))) { goto B41; }
$l25 = 0.0;
if (((((int)(($l15 > (0.5)))) === 0))) { goto B41; }
$l25 = 0.0;
$l15 = (namespace\__loadF64($l22 + 824)) - $l15;
if (((((int)(((\abs($l15)) > (0.5)))) === 0))) { goto B41; }
$l25 = $l15;
B41:
$l15 = (namespace\__loadF64($l22 + 808));
$l26 = (namespace\__loadF64($l1 + 16));
$l25 = $l25 + $l26;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B56; }
$l24 = $l25;
if ((($l25 != (0.0)))) { goto B56; }
$l24 = 0.0;
B56:
$l25 = $l4 + $l15;
$l27 = (namespace\__loadF64($l22 + 816));
$l15 = 0.0;
$l4 = 0.0;
$l3 = $l3 + ($l24 - $l26);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B72; }
$l4 = $l3;
if ((($l3 != (0.0)))) { goto B72; }
$l4 = 0.0;
B72:
namespace\__storeF64($l21 + 296, $l24);
$t21 = namespace\__loadF64($l1);
namespace\__storeF64($l21 + 280, $l25 + $t21);
$l24 = $l6 + $l27;
namespace\__storeF64($l21 + 288, $l24);
$l9 = ($l13 & 1) ? $l9 : (0.0);
$l24 = $l9 + $l24;
namespace\__storeF64($l21 + 304, $l7);
$l25 = $l25 + $l2;
$l7 = ($l7 - $l9) - (($l14 & 1) ? $l10 : (0.0));
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B90; }
$l15 = $l7;
if ((($l7 != (0.0)))) { goto B90; }
$l15 = 0.0;
B90:
namespace\__storeF64($l21 + 272, $l15);
namespace\__storeF64($l21 + 264, $l4);
namespace\__storeF64($l21 + 256, $l24);
namespace\__storeF64($l21 + 248, $l25);
if (((($l11 & 1) === 0))) { goto B104; }
F683::run(($l21 + 224) & 0xFFFFFFFF, $l0, $l5, $l8);
goto B103;
B104:
namespace\__zero24($l21 + 224);
B103:
$l22 = ($l0 + 2840) & 0xFFFFFFFF;
F661::run(($l21 + 112) & 0xFFFFFFFF, $l1, ($l21 + 280) & 0xFFFFFFFF, ($l21 + 248) & 0xFFFFFFFF, $l13, $l14, ($l21 + 224) & 0xFFFFFFFF, ($l0 + 1328) & 0xFFFFFFFF, ($l0 + 2192) & 0xFFFFFFFF, $l22);
if (((($l17 & 1) === 0))) { goto B116; }
if (($l12 & 1)) { goto B116; }
$l1 = (($l14 & 1) ? 0 : 2) | (($l13 ^ 4294967295) & 1);
if ((($l1 === 0))) { goto B116; }
$l28 = (F143::run(($l21 + 112) & 0xFFFFFFFF, $l22));
$l29 = (namespace\__loadI64($l0 + 2848));
$l22 = (namespace\__loadI32($l0 + 2840));
if (((($l18 & 1) === 0))) { goto B130; }
if ((!(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B15; }
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B135; }
namespace\__store24($l21 + 312, 0, $l29, $l22);
namespace\f144(($l21 + 312) & 0xFFFFFFFF, $l29, $l29, 2224326369);
$l22 = (namespace\__loadI32($l21 + 312));
$l29 = (namespace\__loadI64($l21 + 320));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l21 + 328)), $l29, $l22);
B135:
$l14 = ($l22 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64($l14 + 584, $l20);
namespace\__storeF64($l14 + 576, $l19);
B130:
if ((!(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B14; }
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B160; }
namespace\__store24($l21 + 312, 0, $l29, $l22);
namespace\f144(($l21 + 312) & 0xFFFFFFFF, $l29, $l29, 2224326369);
$l22 = (namespace\__loadI32($l21 + 312));
$l29 = (namespace\__loadI64($l21 + 320));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l21 + 328)), $l29, $l22);
B160:
namespace\__storeI328((($l22 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 691, $l1);
B116:
if (((($l11 & 1) === 0))) { goto B181; }
F614::run($l0, $l5, ($l21 + 112) & 0xFFFFFFFF);
goto B12;
B181:
namespace\__storeI328($l21 + 219, (namespace\__loadI328U($l21 + 219)) & 191);
$l28 = (namespace\__loadI64($l0 + 2872));
if (((($l23 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\f48(1112163184, 222);
namespace\__trap();
B17:
namespace\f48(1112163184, 8);
namespace\__trap();
B16:
namespace\f48(1112163184, 27);
namespace\__trap();
B15:
namespace\f48(1112163184, 178);
namespace\__trap();
B14:
namespace\f48(1112163184, 193);
namespace\__trap();
B13:
namespace\__copy($__bloodpdfEngineM, $l21, ($l21 + 112) & 0xFFFFFFFF, 112);
$l11 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B211; }
namespace\__store24($l21 + 312, 0, $l28, $l11);
F619::run(($l21 + 312) & 0xFFFFFFFF, $l28, $l28, 2224326369);
$l11 = (namespace\__loadI32($l21 + 312));
$l23 = (namespace\__loadI64($l21 + 320));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l21 + 328)), $l23, $l11);
B211:
F796::run(((($l11 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l8, $l21);
B12:
$__bloodpdfEngineG0 = ($l21 + 336) & 0xFFFFFFFF;
}
}
