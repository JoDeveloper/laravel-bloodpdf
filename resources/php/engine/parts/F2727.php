<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2727 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l4));
$t2 = ((namespace\__loadI328U($l4 + 24)) + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { goto B18; } elseif ($t2 === 1) { goto B17; } elseif ($t2 === 2) { goto B16; } elseif ($t2 === 3) { goto B15; } elseif ($t2 === 4) { goto B14; } elseif ($t2 === 5) { goto B13; } elseif ($t2 === 6) { goto B12; } else { goto B19; }
B19:
namespace\__storeI64($l3, $l6);
F176::run($l5, $l1, $l2, $l3, 0, 128);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l5)))) { goto B10; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 80) & 0xFFFFFFFF, $l4, 56);
if ((((namespace\__loadI328U($l5 + 80)) < 2))) { goto B31; }
namespace\f179(($l5 + 80) & 0xFFFFFFFF);
B31:
F2682::run($l0, $l1, $l2, $l3, $l6, 1277368);
goto B7;
B18:
$l2 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((((int)(($l2 === 0))) === 0))) { goto B11; }
namespace\f45(1635683855, 6);
namespace\__trap();
B17:
$l2 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((((int)(($l2 === 0))) === 0))) { goto B8; }
namespace\f45(1635683855, 19);
namespace\__trap();
B16:
F2728::run($l0, $l1, $l2, $l3, $l6, 1277320);
goto B7;
B15:
F2728::run($l0, $l1, $l2, $l3, $l6, 1277296);
goto B7;
B14:
F2728::run($l0, $l1, $l2, $l3, $l6, 1277272);
goto B7;
B13:
F2728::run($l0, $l1, $l2, $l3, $l6, 1277248);
goto B7;
B12:
namespace\__storeI64($l3, $l6);
$t9 = namespace\__loadI64($l4 + 8);
F2715::run($l5, $l1, $l2, $l3, $l6, $t9, 1277320);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B9; }
namespace\__copy($__bloodpdfEngineM, $l0, $l4, 72);
goto B7;
B11:
namespace\__storeI64($l3, $l2);
$t12 = namespace\__loadI64($l4 + 16);
F2729::run($l0, $l6, 1, $t12);
goto B7;
B10:
namespace\__copy($__bloodpdfEngineM, $l0, $l4, 72);
goto B7;
B9:
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 152, $l7);
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l4)));
if ((($l7 < 1))) { goto B89; }
namespace\f64(($l5 + 136) & 0xFFFFFFFF);
B89:
F2682::run($l0, $l1, $l2, $l3, $l6, 1277320);
goto B7;
B8:
namespace\__storeI64($l3, $l2);
$t17 = namespace\__loadI64($l4 + 16);
F2729::run($l0, $l6, 0, $t17);
B7:
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
