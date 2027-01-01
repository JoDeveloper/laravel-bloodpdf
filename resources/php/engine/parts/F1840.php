<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1840 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = $l4 & 255;
if ($t0 === 0) { goto B17; } elseif ($t0 === 1) { goto B16; } elseif ($t0 === 2) { goto B15; } elseif ($t0 === 3) { goto B14; } else { goto B17; }
B17:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l3, 64);
goto B13;
B16:
$l2 = ($l2 + 64) & 0xFFFFFFFF;
F1556::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l2);
F1407::run($l5, $l3, $l2);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 64)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
goto B13;
B15:
$l4 = ($l2 + 64) & 0xFFFFFFFF;
F1556::run(($l5 + 160) & 0xFFFFFFFF, $l1, $l4);
F1407::run(($l5 + 96) & 0xFFFFFFFF, $l3, $l4);
$l1 = ($l2 + 32) & 0xFFFFFFFF;
F1556::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, $l1);
F1407::run($l5, ($l5 + 96) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 64)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
goto B13;
B14:
$l6 = (namespace\__loadF64($l2));
$l7 = (namespace\__loadF64($l1 + 8));
$l8 = (namespace\__loadF64($l1));
$l9 = 0.0;
$l10 = 0.0;
$l11 = (namespace\__loadF64($l2 + 24));
$t17 = namespace\__loadF64($l1 + 16);
$l12 = (namespace\__loadF64($l2 + 8));
$l13 = ($l11 + $t17) + $l12;
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B71; }
$l10 = $l13;
if ((($l13 != (0.0)))) { goto B71; }
$l10 = 0.0;
B71:
$l7 = $l7 - $l6;
$l8 = $l8 - $l11;
$t21 = namespace\__loadF64($l1 + 24);
$l13 = (namespace\__loadF64($l2 + 16));
$l14 = ($l6 + $t21) + $l13;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B87; }
$l9 = $l14;
if ((($l14 != (0.0)))) { goto B87; }
$l9 = 0.0;
B87:
F1766::run($l5, $l3, ($l11 + (($l6 + $l12) + $l13)) * (0.25));
namespace\__storeF64($l0 + 24, $l9);
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l8);
namespace\__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
B13:
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
