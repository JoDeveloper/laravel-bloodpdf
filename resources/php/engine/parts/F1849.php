<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1849 {
public static function run($l0, $l1, $l2) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l3 = (namespace\__loadF32($l1 + 32));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B10; }
$l4 = (namespace\__loadF64($l1));
goto B9;
B10:
$l4 = $l3;
B9:
$l3 = (namespace\__loadF32($l1 + 36));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B22; }
$l5 = (namespace\__loadF64($l1 + 8));
goto B21;
B22:
$l5 = $l3;
B21:
$l3 = (namespace\__loadF32($l1 + 40));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B34; }
$l6 = (namespace\__loadF64($l1 + 16));
goto B33;
B34:
$l6 = $l3;
B33:
$l3 = (namespace\__loadF32($l1 + 44));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B46; }
$l7 = (namespace\__loadF64($l1 + 24));
$l8 = $l7;
goto B45;
B46:
$l7 = (namespace\__loadF64($l1 + 24));
$l8 = $l3;
B45:
$l9 = (F1883::run((namespace\__loadF64($l1)), $l2));
$l10 = (F1883::run((namespace\__loadF64($l1 + 8)), $l2));
$l11 = (F1883::run((namespace\__loadF64($l1 + 16)), $l2));
$l7 = (F1883::run($l7, $l2));
$l4 = (F1883::run($l4, $l2));
$l5 = (F1883::run($l5, $l2));
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF32($l0 + 40, namespace\__f32((F1883::run($l6, $l2))));
namespace\__storeF32($l0 + 36, namespace\__f32($l5));
namespace\__storeF32($l0 + 32, namespace\__f32($l4));
namespace\__storeF64($l0 + 24, $l7);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeF64($l0, $l9);
namespace\__storeI64($l0 + 56, 0);
namespace\__storeF32($l0 + 44, namespace\__f32((F1883::run($l8, $l2))));
}
}
