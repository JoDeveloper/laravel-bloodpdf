<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2409 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((((namespace\__loadI328U($l1 + 552)) !== 1))) { goto B10; }
$l10 = (namespace\__loadI32($l1 + 553));
if ((($l10 < 16777216))) { goto B10; }
namespace\__storeI64($l9 + 464, 0);
namespace\__storeI64($l9 + 472, 0);
namespace\__storeF64($l9 + 488, (namespace\__loadF64($l1 + 472)));
namespace\__storeF64($l9 + 480, (namespace\__loadF64($l1 + 464)));
F1869::run($l0, ($l9 + 464) & 0xFFFFFFFF, $l10);
B10:
if (((namespace\__loadI328U($l1 + 916)))) { goto B26; }
namespace\__storeF64($l9 + 552, (namespace\__loadF64($l1 + 848)));
namespace\__storeF64($l9 + 544, (namespace\__loadF64($l1 + 840)));
namespace\__storeF64($l9 + 536, (namespace\__loadF64($l1 + 816)));
namespace\__storeF64($l9 + 528, (namespace\__loadF64($l1 + 808)));
if ((($l3 === 4294967295))) { goto B39; }
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B38; }
B39:
if ((((namespace\__loadI328U($l2 + 3)) === 0))) { goto B26; }
$t16 = namespace\__loadI32($l2);
F1869::run($l0, ($l9 + 528) & 0xFFFFFFFF, $t16);
goto B26;
B38:
$l3 = ($l5 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 3051) & 0xFFFFFFFF))) === 0))) { goto B52; }
$t19 = namespace\__loadI32($l3 + 3048);
F1869::run($l0, ($l9 + 528) & 0xFFFFFFFF, $t19);
B52:
namespace\__fill($__bloodpdfEngineM, ($l9 + 368) & 0xFFFFFFFF, 0, 96);
namespace\__fill($__bloodpdfEngineM, ($l9 + 304) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l9 + 344, -4647714812233515008);
namespace\__storeI64($l9 + 336, -4647714812233515008);
namespace\__fill($__bloodpdfEngineM, ($l9 + 240) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l9 + 280, -4647714812233515008);
namespace\__storeI64($l9 + 272, -4647714812233515008);
F1951::run($l0, $l3, $l4, $l7, $l8, ($l9 + 528) & 0xFFFFFFFF, ($l9 + 368) & 0xFFFFFFFF, ($l9 + 304) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF, ($l9 + 240) & 0xFFFFFFFF, 1);
B26:
$l2 = (namespace\__loadI328U($l1 + 428));
$l11 = (namespace\__loadF64($l1 + 416));
$l3 = (namespace\__loadI328U($l1 + 412));
$l12 = (namespace\__loadF64($l1 + 400));
$t24 = namespace\__loadF64($l1 + 368);
$t25 = namespace\__loadI328U($l1 + 380);
if ((((F687::run($t24, $t25)) > (0.0)))) { goto B78; }
$t28 = namespace\__loadF64($l1 + 384);
$t29 = namespace\__loadI328U($l1 + 396);
if ((((F687::run($t28, $t29)) > (0.0)))) { goto B78; }
if ((((F687::run($l12, $l3)) > (0.0)))) { goto B78; }
if (((((int)(((F687::run($l11, $l2)) > (0.0)))) === 0))) { goto B77; }
B78:
$l13 = 1.0;
$l12 = 1.0;
$t36 = namespace\__loadF64($l1 + 464);
$l14 = (namespace\__loadF64($l1 + 504));
$t38 = namespace\__loadF64($l1 + 488);
$l11 = ($t36 - $l14) - $t38;
if ((($l11 < (1.0)))) { goto B98; }
$l12 = 1.0;
if ((($l11 != $l11))) { goto B98; }
$l12 = $l11;
if ((($l11 != (1.0)))) { goto B98; }
$l12 = 1.0;
B98:
$l3 = ($l1 + 416) & 0xFFFFFFFF;
$l2 = ($l1 + 400) & 0xFFFFFFFF;
$l7 = ($l1 + 384) & 0xFFFFFFFF;
$l5 = ($l1 + 368) & 0xFFFFFFFF;
$t42 = namespace\__loadF64($l1 + 472);
$l15 = (namespace\__loadF64($l1 + 480));
$t44 = namespace\__loadF64($l1 + 496);
$l11 = ($t42 - $l15) - $t44;
if ((($l11 < (1.0)))) { goto B118; }
if ((($l11 != $l11))) { goto B118; }
$l13 = $l11;
if ((($l11 != (1.0)))) { goto B118; }
$l13 = 1.0;
B118:
namespace\__storeF64($l9 + 520, $l13);
namespace\__storeF64($l9 + 512, $l12);
namespace\__storeF64($l9 + 504, $l15);
namespace\__storeF64($l9 + 496, $l14);
namespace\__fill($__bloodpdfEngineM, ($l9 + 176) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l9 + 216, -4647714812233515008);
namespace\__storeI64($l9 + 208, -4647714812233515008);
namespace\__storeI328($l9 + 136, 0);
F1662::run($l0, ($l9 + 496) & 0xFFFFFFFF, ($l9 + 176) & 0xFFFFFFFF, $l5, $l7, $l2, $l3, 0, ($l9 + 136) & 0xFFFFFFFF);
B77:
namespace\__storeF64($l9 + 128, (namespace\__loadF64($l1 + 848)));
namespace\__storeF64($l9 + 120, (namespace\__loadF64($l1 + 840)));
$l14 = (namespace\__loadF64($l1 + 816));
namespace\__storeF64($l9 + 112, $l14);
$l12 = (namespace\__loadF64($l1 + 808));
namespace\__storeF64($l9 + 104, $l12);
F1011::run($l0, ($l9 + 104) & 0xFFFFFFFF);
$t52 = namespace\f1665($l12);
$l13 = $l12 - $t52;
$l11 = (namespace\__loadF64($l1 + 864));
if ((($l11 == (1.0)))) { goto B158; }
namespace\__storeF64($l9 + 80, $l11);
namespace\__storeI64($l9 + 72, 0);
namespace\__storeI64($l9 + 64, 0);
namespace\__storeF64($l9 + 56, $l11);
$l15 = (1.0) - $l11;
$l13 = ($l12 * $l15) + ($l13 * $l11);
$l12 = $l15 * $l14;
$l1 = ($l9 + 56) & 0xFFFFFFFF;
goto B157;
B158:
if (((((int)(((\abs($l13)) > (1.0E-5)))) === 0))) { goto B156; }
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l9 + 8, 4607182418800017408);
namespace\__storeI64($l9 + 24, 0);
namespace\__storeI64($l9 + 32, 4607182418800017408);
$l12 = 0.0;
$l1 = ($l9 + 8) & 0xFFFFFFFF;
B157:
namespace\__storeF64($l1 + 40, $l12);
namespace\__storeF64($l1 + 32, $l13);
F1640::run($l0, $l1);
B156:
$__bloodpdfEngineG0 = ($l9 + 560) & 0xFFFFFFFF;
}
}
