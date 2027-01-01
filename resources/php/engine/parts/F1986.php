<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1986 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1984::run(($l5 + 72) & 0xFFFFFFFF, $l1);
namespace\__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, 40);
F1985::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l5 + 8)) === 0))) { goto B11; }
$l6 = (namespace\__loadI64($l5 + 88));
namespace\__storeI64($l5 + 88, 0);
namespace\__storeI64($l5 + 48, $l6);
$l6 = (namespace\__loadI64($l5 + 96));
namespace\__storeI64($l5 + 96, 0);
namespace\__storeI64($l5 + 56, $l6);
$l6 = (namespace\__loadI64($l5 + 104));
namespace\__storeI64($l5 + 104, 0);
namespace\__storeI64($l5 + 64, $l6);
$l7 = (namespace\__loadF64($l5 + 80));
$l1 = (namespace\f63(1240936, ($l5 + 48) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 64)) < 1))) { goto B31; }
namespace\f64(($l5 + 48) & 0xFFFFFFFF);
B31:
$t9 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t9 === 0) { goto B46; } elseif ($t9 === 1) { goto B45; } elseif ($t9 === 2) { goto B44; } elseif ($t9 === 3) { goto B43; } elseif ($t9 === 4) { goto B42; } elseif ($t9 === 5) { goto B41; } elseif ($t9 === 6) { goto B40; } elseif ($t9 === 7) { goto B39; } elseif ($t9 === 8) { goto B47; } elseif ($t9 === 9) { goto B47; } elseif ($t9 === 10) { goto B38; } else { goto B37; }
B47:
$l7 = ($l3 * $l7) * (0.5);
goto B37;
B46:
$l7 = $l7 * (1.3333333333333333);
goto B37;
B45:
$l7 = $l7 * (96.0);
goto B37;
B44:
$l7 = $l7 * (37.79527559055118);
goto B37;
B43:
$l7 = $l7 * (3.7795275590551185);
goto B37;
B42:
$l7 = $l3 * $l7;
goto B37;
B41:
$l7 = $l2 * (namespace\__fdiv($l7, (100.0)));
goto B37;
B40:
$l7 = $l7 * (16.0);
goto B37;
B39:
$l7 = $l7 * (0.9448818897637796);
goto B37;
B38:
$l7 = $l4 * $l7;
B37:
$l6 = \unpack('q', \pack('e', $l7))[1];
$l8 = 1;
goto B10;
B11:
$l8 = 0;
if ((((namespace\__loadI328U($l5 + 72)) !== 1))) { goto B85; }
F1987::run(($l5 + 72) & 0xFFFFFFFF);
B85:
$l6 = 0;
B10:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l8);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
}
}
