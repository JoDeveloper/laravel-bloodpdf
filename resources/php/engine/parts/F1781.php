<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1781 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\f65($l6, $l1);
$l7 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l6 + 72, $l7);
$l8 = (namespace\__loadI64($l6 + 8));
namespace\__storeI64($l6 + 64, $l8);
namespace\__storeI32($l6 + 60, (namespace\__loadI32($l6 + 4)));
$l1 = (namespace\__loadI32($l6));
namespace\__storeI32($l6 + 56, $l1);
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = namespace\__add64((($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8), -5);
if ((((6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
$l1 = ($l9) ? (($l6 + 56) & 0xFFFFFFFF) : $l1;
$t5 = ($l8 & 0xFFFFFFFF);
if ($t5 === 0) { goto B32; } elseif ($t5 === 1) { goto B28; } elseif ($t5 === 2) { goto B21; } elseif ($t5 === 3) { goto B21; } elseif ($t5 === 4) { goto B21; } elseif ($t5 === 5) { goto B29; } elseif ($t5 === 6) { goto B31; } else { goto B32; }
B32:
if ((((namespace\f21($l1, 1056482, 5)) === 0))) { goto B30; }
goto B21;
B31:
if (((namespace\f21($l1, 1057147, 11)))) { goto B21; }
B30:
if ((($l7 < 1))) { goto B45; }
namespace\f64(($l6 + 56) & 0xFFFFFFFF);
B45:
$l1 = 1;
namespace\__storeI328($l0 + 16, 1);
namespace\__storeF64($l0 + 8, $l2);
goto B19;
B29:
if ((((namespace\f21($l1, 1057116, 10)) === 0))) { goto B27; }
goto B21;
B28:
if (((namespace\f21($l1, 1051721, 6)))) { goto B21; }
B27:
if ((($l7 < 1))) { goto B64; }
namespace\f64(($l6 + 56) & 0xFFFFFFFF);
B64:
$l1 = 1;
if (((($l5 & 1) === 0))) { goto B20; }
namespace\__storeI328($l0 + 16, 1);
namespace\__storeF64($l0 + 8, $l3);
goto B19;
B21:
F1079::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l4, 12.0, $l2, $l3);
if ((($l7 < 1))) { goto B77; }
namespace\f64(($l6 + 56) & 0xFFFFFFFF);
B77:
if ((((namespace\__loadI328U($l6 + 24)) !== 1))) { goto B20; }
if ((((namespace\__loadI328U($l6 + 48)) !== 1))) { goto B20; }
$l2 = (namespace\__loadF64($l6 + 32));
namespace\__storeI328($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l2);
$l1 = 1;
goto B19;
B20:
$l1 = 0;
B19:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
