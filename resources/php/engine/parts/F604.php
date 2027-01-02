<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F604 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l8 = ($__bloodpdfEngineG0 - 1152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F242::run(($l8 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1, $l7);
F328::run($l8, ($l8 + 584) & 0xFFFFFFFF);
$l9 = (namespace\__loadF64($l8 + 8));
$l10 = (namespace\__loadF64($l8 + 1088));
$l11 = (namespace\__loadF64($l8 + 1072));
$l12 = (namespace\__loadF64($l8 + 1048));
$l13 = (namespace\__loadF64($l8));
$t5 = namespace\__loadI328U($l2 + 300);
F323::run(($l8 + 16) & 0xFFFFFFFF, $t5, ($l8 + 584) & 0xFFFFFFFF);
$l2 = ($l0 + 568) & 0xFFFFFFFF;
$l7 = ($l0 + 592) & 0xFFFFFFFF;
$l14 = (\ceil((($l13 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
if (($l5 & 255)) { goto B35; }
$l15 = (namespace\__loadF64($l8 + 520));
goto B34;
B35:
$t8 = namespace\__loadF64($l8 + 504);
$l15 = ((((\floor(((($l12 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $t8) - $l14;
namespace\__storeF64($l8 + 520, $l15);
B34:
$l16 = (namespace\__loadF64($l8 + 536));
$l17 = (namespace\__loadF64($l8 + 496));
$l3 = (namespace\__loadI328U($l8 + 396));
$l18 = (namespace\__loadF64($l8 + 384));
$l19 = (namespace\__loadF64($l8 + 560));
$l1 = (namespace\__loadI328U($l8 + 444));
$l20 = (namespace\__loadF64($l8 + 432));
namespace\__fill($__bloodpdfEngineM, $l7, 0, 216);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 16) & 0xFFFFFFFF, 568);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l4)));
$l21 = (namespace\__loadI64($l0 + 584));
if ((($l21 > 0))) { goto B69; }
if ((($l21 !== -5764607523034234880))) { goto B68; }
B69:
namespace\f115($l2);
B68:
$l18 = (F687::run($l18, $l3));
$l20 = (F687::run($l20, $l1));
namespace\__storeI64($l0 + 888, 0);
$t24 = F686::run($l11);
namespace\__storeF64($l0 + 880, $l12 - $t24);
namespace\__storeF64($l0 + 872, (F686::run($l10)));
namespace\__storeF64($l0 + 864, $l6);
namespace\__storeF64($l0 + 848, $l9);
namespace\__storeF64($l0 + 840, $l13);
namespace\__storeF64($l0 + 824, $l14);
namespace\__storeF64($l0 + 816, ($l18 + $l17) + $l16);
namespace\__storeF64($l0 + 808, ($l20 + $l15) + $l19);
namespace\__storeI328($l0 + 916, 0);
namespace\__storeI64($l0 + 896, 0);
namespace\__storeI64($l0 + 904, 0);
namespace\__storeI32($l0 + 912, 0);
namespace\__storeF64($l0 + 832, (\ceil((($l9 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
namespace\__storeF64($l0 + 856, (\ceil((((namespace\__fdiv($l9, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$__bloodpdfEngineG0 = ($l8 + 1152) & 0xFFFFFFFF;
}
}
