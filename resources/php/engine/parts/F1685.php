<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1685 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
$l7 = 0;
$t0 = $l1 & 255;
if ($t0 === 0) { goto B8; } elseif ($t0 === 1) { goto B10; } elseif ($t0 === 2) { goto B14; } elseif ($t0 === 3) { goto B13; } elseif ($t0 === 4) { goto B15; } elseif ($t0 === 5) { goto B15; } elseif ($t0 === 6) { goto B15; } elseif ($t0 === 7) { goto B15; } elseif ($t0 === 8) { goto B15; } elseif ($t0 === 9) { goto B15; } elseif ($t0 === 10) { goto B15; } elseif ($t0 === 11) { goto B16; } elseif ($t0 === 12) { goto B15; } elseif ($t0 === 13) { goto B15; } elseif ($t0 === 14) { goto B15; } elseif ($t0 === 15) { goto B16; } elseif ($t0 === 16) { goto B16; } elseif ($t0 === 17) { goto B15; } elseif ($t0 === 18) { goto B12; } elseif ($t0 === 19) { goto B11; } elseif ($t0 === 20) { goto B8; } else { goto B15; }
B16:
namespace\__storeI64($l3 + 76, 0);
namespace\__storeI32($l3 + 72, 1097352);
namespace\__storeI64($l3 + 84, 0);
namespace\__storeI32($l3 + 92, 0);
F807::run(($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
$l7 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 64, $l7);
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 24)));
namespace\f191(($l3 + 48) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
if ((($l7 < 1))) { goto B33; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B33:
namespace\f186(($l3 + 72) & 0xFFFFFFFF, 1049197, 3, 2528003497);
goto B9;
B15:
namespace\__storeI64($l3 + 76, 0);
namespace\__storeI32($l3 + 72, 1097352);
namespace\__storeI64($l3 + 84, 0);
namespace\__storeI32($l3 + 92, 0);
F807::run($l3, $l1, $l2);
$l7 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 64, $l7);
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3)));
namespace\f191(($l3 + 48) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
if ((($l7 < 1))) { goto B54; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B54:
namespace\f186(($l3 + 72) & 0xFFFFFFFF, 1093905, 2, 2528003497);
goto B9;
B14:
$l7 = 4;
$l6 = 1091205;
goto B8;
B13:
$l7 = 4;
$l6 = 1091200;
goto B8;
B12:
$l7 = 4;
$l6 = 1091190;
goto B8;
B11:
$l7 = 4;
$l6 = 1091195;
goto B8;
B10:
$l7 = 4;
$l6 = 1091210;
goto B8;
B9:
$l4 = (namespace\__loadI64($l3 + 88));
$l7 = (namespace\__loadI64($l3 + 80));
$l5 = (namespace\__loadI32($l3 + 76));
$l6 = (namespace\__loadI32($l3 + 72));
B8:
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI32($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
