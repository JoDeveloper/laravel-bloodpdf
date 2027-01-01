<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1940 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI64($l5 + 140, 0);
namespace\__storeI32($l5 + 136, 1098060);
namespace\__storeI64($l5 + 148, 0);
$l6 = 0;
namespace\__storeI32($l5 + 156, 0);
namespace\__storeI64($l5 + 116, 0);
namespace\__storeI32($l5 + 112, 1098060);
namespace\__storeI64($l5 + 124, 0);
namespace\__storeI32($l5 + 132, 0);
$l7 = ($l1 + 2496) & 0xFFFFFFFF;
$l8 = ((($l5 + 32) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B34; }
$t2 = (namespace\__loadI328U($l2));
if ($t2 === 0) { goto B38; } elseif ($t2 === 1) { goto B29; } elseif ($t2 === 2) { goto B29; } elseif ($t2 === 3) { goto B37; } elseif ($t2 === 4) { goto B29; } elseif ($t2 === 5) { goto B39; } else { goto B29; }
B39:
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328U((($l2 + 32) & 0xFFFFFFFF)));
$l6 = $l6 & 1;
if ((($l6 === 0))) { goto B31; }
goto B30;
B38:
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t5 = namespace\__loadI32($l10);
$l12 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$l11 = (int)(($l12 < -6917529027641081856));
$l10 = ($l11) ? $l10 : $t5;
$t7 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = ($l11) ? (((($l12 >> 56) & 255)) & 31) : $t7;
if (((($l6 & 1) === 0))) { goto B32; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
goto B29;
B37:
F720::run(($l5 + 32) & 0xFFFFFFFF, $l7, $l4, ($l2 + 8) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l5 + 32)))) { goto B33; }
goto B29;
B34:
namespace\__storeI328($l0 + 1, $l9);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 136)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 144)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l5 + 120)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l5 + 128)));
namespace\__storeI328($l0, $l6 & 1);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
return;
B33:
$l12 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l5 + 80, $l12);
$l13 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l5 + 72, $l13);
$l14 = (namespace\__loadI64($l8));
namespace\__storeI64($l5 + 64, $l14);
$l10 = (int)(($l12 < -6917529027641081856));
$l12 = ($l10) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l10 = ($l10) ? (($l5 + 64) & 0xFFFFFFFF) : (($l14 & 0xFFFFFFFF));
if (($l6 & 1)) { goto B101; }
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
if ((((namespace\__loadI64($l5 + 80)) < 1))) { goto B29; }
namespace\f64(($l5 + 64) & 0xFFFFFFFF);
goto B29;
B101:
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
if ((((namespace\__loadI64($l5 + 80)) < 1))) { goto B29; }
namespace\f64(($l5 + 64) & 0xFFFFFFFF);
goto B29;
B32:
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
goto B29;
B31:
$l12 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$t26 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l15 = (int)(($l12 < -6917529027641081856));
if ((((($l15) ? (((($l12 >> 56) & 255)) & 31) : $t26) !== 8))) { goto B30; }
$t28 = namespace\__loadI32($l10);
if ((((namespace\__loadI64((($l15) ? $l10 : $t28))) !== 7310590615319703398))) { goto B30; }
$l6 = 1;
$l9 = $l11;
goto B29;
B30:
$t31 = F1934::run($l1, $l10);
F795::run(($l5 + 8) & 0xFFFFFFFF, $l11, $t31);
$l12 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 104, $l12);
$l13 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 96, $l13);
namespace\__storeI32($l5 + 92, (namespace\__loadI32($l5 + 12)));
$l10 = (namespace\__loadI32($l5 + 8));
namespace\__storeI32($l5 + 88, $l10);
$l11 = (int)(($l12 < -6917529027641081856));
$l12 = ($l11) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l10 = ($l11) ? (($l5 + 88) & 0xFFFFFFFF) : $l10;
if ((($l6 === 0))) { goto B154; }
F92::run(($l5 + 112) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 1;
if ((((namespace\__loadI64($l5 + 104)) < 1))) { goto B29; }
namespace\f64(($l5 + 88) & 0xFFFFFFFF);
goto B29;
B154:
F92::run(($l5 + 136) & 0xFFFFFFFF, $l10, $l12, 1581813555);
$l6 = 0;
if ((((namespace\__loadI64($l5 + 104)) < 1))) { goto B29; }
namespace\f64(($l5 + 88) & 0xFFFFFFFF);
B29:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
