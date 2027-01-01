<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2334 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if ((((namespace\__loadI328U($l1 + 552)) !== 1))) { goto B10; }
$l9 = (namespace\__loadI32($l1 + 553));
if ((($l9 < 16777216))) { goto B10; }
namespace\__storeI64($l8 + 464, 0);
namespace\__storeI64($l8 + 472, 0);
namespace\__storeF64($l8 + 488, (namespace\__loadF64($l1 + 472)));
namespace\__storeF64($l8 + 480, (namespace\__loadF64($l1 + 464)));
F1853::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l9);
B10:
if (((namespace\__loadI328U($l1 + 916)))) { goto B26; }
namespace\__storeF64($l8 + 552, (namespace\__loadF64($l1 + 848)));
namespace\__storeF64($l8 + 544, (namespace\__loadF64($l1 + 840)));
namespace\__storeF64($l8 + 536, (namespace\__loadF64($l1 + 816)));
namespace\__storeF64($l8 + 528, (namespace\__loadF64($l1 + 808)));
if ((($l3 === 4294967295))) { goto B38; }
$t13 = namespace\__loadI64($l5 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B38; }
$l3 = ((namespace\__loadI32($l5 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 3027) & 0xFFFFFFFF))) === 0))) { goto B44; }
$t18 = namespace\__loadI32($l3 + 3024);
F1853::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t18);
B44:
namespace\__fill($__bloodpdfEngineM, ($l8 + 368) & 0xFFFFFFFF, 0, 96);
namespace\__fill($__bloodpdfEngineM, ($l8 + 304) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l8 + 344, -4647714812233515008);
namespace\__storeI64($l8 + 336, -4647714812233515008);
namespace\__fill($__bloodpdfEngineM, ($l8 + 240) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l8 + 280, -4647714812233515008);
namespace\__storeI64($l8 + 272, -4647714812233515008);
F1926::run($l0, $l3, $l4, $l6, $l7, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 368) & 0xFFFFFFFF, ($l8 + 304) & 0xFFFFFFFF, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 240) & 0xFFFFFFFF, 1);
goto B26;
B38:
if ((((namespace\__loadI328U($l2 + 3)) === 0))) { goto B26; }
$t21 = namespace\__loadI32($l2);
F1853::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t21);
B26:
$l2 = (namespace\__loadI328U($l1 + 428));
$l10 = (namespace\__loadF64($l1 + 416));
$l3 = (namespace\__loadI328U($l1 + 412));
$l11 = (namespace\__loadF64($l1 + 400));
$t26 = namespace\__loadF64($l1 + 368);
$t27 = namespace\__loadI328U($l1 + 380);
if ((((F620::run($t26, $t27)) > (0.0)))) { goto B78; }
$t30 = namespace\__loadF64($l1 + 384);
$t31 = namespace\__loadI328U($l1 + 396);
if ((((F620::run($t30, $t31)) > (0.0)))) { goto B78; }
if ((((F620::run($l11, $l3)) > (0.0)))) { goto B78; }
if (((((int)(((F620::run($l10, $l2)) > (0.0)))) === 0))) { goto B77; }
B78:
$l12 = 1.0;
$l11 = 1.0;
$t38 = namespace\__loadF64($l1 + 464);
$l13 = (namespace\__loadF64($l1 + 504));
$t40 = namespace\__loadF64($l1 + 488);
$l10 = ($t38 - $l13) - $t40;
if ((($l10 < (1.0)))) { goto B98; }
$l11 = 1.0;
if ((($l10 != $l10))) { goto B98; }
$l11 = $l10;
if ((($l10 != (1.0)))) { goto B98; }
$l11 = 1.0;
B98:
$l3 = ($l1 + 416) & 0xFFFFFFFF;
$l2 = ($l1 + 400) & 0xFFFFFFFF;
$l5 = ($l1 + 384) & 0xFFFFFFFF;
$l6 = ($l1 + 368) & 0xFFFFFFFF;
$t44 = namespace\__loadF64($l1 + 472);
$l14 = (namespace\__loadF64($l1 + 480));
$t46 = namespace\__loadF64($l1 + 496);
$l10 = ($t44 - $l14) - $t46;
if ((($l10 < (1.0)))) { goto B118; }
if ((($l10 != $l10))) { goto B118; }
$l12 = $l10;
if ((($l10 != (1.0)))) { goto B118; }
$l12 = 1.0;
B118:
namespace\__storeF64($l8 + 520, $l12);
namespace\__storeF64($l8 + 512, $l11);
namespace\__storeF64($l8 + 504, $l14);
namespace\__storeF64($l8 + 496, $l13);
namespace\__fill($__bloodpdfEngineM, ($l8 + 176) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l8 + 216, -4647714812233515008);
namespace\__storeI64($l8 + 208, -4647714812233515008);
namespace\__storeI328($l8 + 136, 0);
F1587::run($l0, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 176) & 0xFFFFFFFF, $l6, $l5, $l2, $l3, 0, ($l8 + 136) & 0xFFFFFFFF);
B77:
namespace\__storeF64($l8 + 128, (namespace\__loadF64($l1 + 848)));
namespace\__storeF64($l8 + 120, (namespace\__loadF64($l1 + 840)));
$l13 = (namespace\__loadF64($l1 + 816));
namespace\__storeF64($l8 + 112, $l13);
$l10 = (namespace\__loadF64($l1 + 808));
namespace\__storeF64($l8 + 104, $l10);
F973::run($l0, ($l8 + 104) & 0xFFFFFFFF);
$t54 = namespace\f1590($l10);
$l12 = $l10 - $t54;
$l11 = (namespace\__loadF64($l1 + 864));
if ((($l11 == (1.0)))) { goto B158; }
namespace\__storeF64($l8 + 56, $l11);
$l14 = (1.0) - $l11;
$l12 = ($l10 * $l14) + ($l12 * $l11);
$l10 = $l14 * $l13;
$l1 = ($l8 + 56) & 0xFFFFFFFF;
goto B157;
B158:
if (((((int)(((\abs($l12)) > (1.0E-5)))) === 0))) { goto B156; }
namespace\__storeI64($l8 + 8, 4607182418800017408);
$l10 = 0.0;
$l11 = 1.0;
$l1 = ($l8 + 8) & 0xFFFFFFFF;
B157:
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeF64($l1 + 40, $l10);
namespace\__storeF64($l1 + 32, $l12);
namespace\__storeF64($l1 + 24, $l11);
F1565::run($l0, $l1);
B156:
$__bloodpdfEngineG0 = ($l8 + 560) & 0xFFFFFFFF;
}
}
