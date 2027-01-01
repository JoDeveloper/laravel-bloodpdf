<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2002 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0.0;
$l4 = (F22::run($l1, 360.0));
if (((((int)(($l4 < (0.0)))) === 0))) { goto B2; }
$l4 = $l4 + (360.0);
if ((($l4 != (360.0)))) { goto B2; }
$l4 = 0.0;
B2:
$l2 = (namespace\f353($l2, 0.0, 1.0));
$l1 = (namespace\f353($l3, 0.0, 1.0));
if ((($l2 != (0.0)))) { goto B17; }
$l4 = $l1;
$l2 = $l1;
goto B16;
B17:
$l3 = namespace\__fdiv($l4, (360.0));
if (((((int)(($l1 < (0.5)))) === 0))) { goto B26; }
$l2 = $l1 * ($l2 + (1.0));
goto B25;
B26:
$l2 = ($l2 + $l1) - ($l2 * $l1);
B25:
$l5 = ($l1 + $l1) - $l2;
$l1 = (F2170::run($l5, $l2, $l3 + (0.3333333333333333)));
$l4 = (F2170::run($l5, $l2, $l3));
$l2 = (F2170::run($l5, $l2, $l3 + (-0.3333333333333333)));
B16:
namespace\__storeF64($l0 + 16, $l2);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l1);
}
}
