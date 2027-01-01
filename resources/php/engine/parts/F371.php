<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F371 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
if (((($l1 & 1) === 0))) { goto B19; }
namespace\__copy($__bloodpdfEngineM, $l0, $l2, 568);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 568);
return;
B19:
$l3 = ($l0 + 416) & 0xFFFFFFFF;
$l4 = ($l0 + 400) & 0xFFFFFFFF;
$l5 = ($l0 + 384) & 0xFFFFFFFF;
$l6 = ($l0 + 368) & 0xFFFFFFFF;
$l1 = ($l0 + 320) & 0xFFFFFFFF;
$l7 = ($l0 + 344) & 0xFFFFFFFF;
$t1 = namespace\__loadI32($l2 + 344);
$t2 = namespace\__loadI64($l2 + 352);
$t3 = namespace\__loadI64($l2 + 360);
F251::run($t1, $t2, $t3);
namespace\__zero24($l2 + 344);
$l8 = (namespace\__loadF64($l2 + 472));
$l9 = (namespace\__loadF64($l2 + 464));
$l10 = (namespace\__loadI328U($l2 + 562));
if ((($l10 !== 1))) { goto B44; }
$l9 = (F2037::run($l9));
$l8 = (F2037::run($l8));
goto B43;
B44:
$l9 = (F2038::run($l9));
$l8 = (F2038::run($l8));
B43:
$l11 = (namespace\f1590((namespace\__loadF64($l2 + 480))));
$l12 = (namespace\f1590((namespace\__loadF64($l2 + 488))));
$l13 = (namespace\f1590((namespace\__loadF64($l2 + 496))));
$l14 = (namespace\f1590((namespace\__loadF64($l2 + 504))));
$l15 = (namespace\f1590((namespace\__loadF64($l2 + 520))));
$l16 = (namespace\f1590((namespace\__loadF64($l2 + 528))));
$l17 = (namespace\f1590((namespace\__loadF64($l2 + 536))));
$l18 = (namespace\f1590((namespace\__loadF64($l2 + 544))));
namespace\__zero24($l7);
$l19 = (namespace\__loadI64($l2 + 320));
namespace\__storeI64($l2 + 320, 0);
namespace\__storeI64($l1, $l19);
$l19 = (namespace\__loadI64($l2 + 328));
namespace\__storeI64($l2 + 328, 0);
namespace\__storeI64($l1 + 8, $l19);
$l19 = (namespace\__loadI64($l2 + 336));
namespace\__storeI64($l2 + 336, 0);
namespace\__storeI64($l1 + 16, $l19);
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 368)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 376)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 392)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 384)));
$l19 = (namespace\__loadI648U((($l2 + 556) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI6432U($l2 + 552));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 408)));
namespace\__storeI64($l4, (namespace\__loadI64($l2 + 400)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 416)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 424)));
$l1 = (namespace\__loadI328U($l2 + 557));
namespace\__copy($__bloodpdfEngineM, $l0, $l2, 320);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 320);
namespace\__storeI648((($l0 + 556) & 0xFFFFFFFF), $l19);
namespace\__storeI6432($l0 + 552, $l20);
namespace\__storeF64($l0 + 504, $l14);
namespace\__storeF64($l0 + 496, $l13);
namespace\__storeF64($l0 + 488, $l12);
namespace\__storeF64($l0 + 480, $l11);
namespace\__storeF64($l0 + 472, $l8);
namespace\__storeF64($l0 + 464, $l9);
namespace\__storeF64($l0 + 544, $l18);
namespace\__storeF64($l0 + 536, $l17);
namespace\__storeF64($l0 + 528, $l16);
namespace\__storeF64($l0 + 520, $l15);
namespace\__storeI64($l0 + 512, 4622945017495814144);
namespace\__storeI64($l0 + 432, (namespace\__loadI64($l2 + 432)));
namespace\__storeI64($l0 + 440, (namespace\__loadI64($l2 + 440)));
namespace\__storeI64($l0 + 448, (namespace\__loadI64($l2 + 448)));
namespace\__storeI64($l0 + 456, (namespace\__loadI64($l2 + 456)));
namespace\__storeI328($l0 + 563, (namespace\__loadI328U($l2 + 563)));
namespace\__storeI328($l0 + 562, $l10);
namespace\__storeI32($l0 + 558, 0);
namespace\__storeI328($l0 + 557, $l1);
}
}
