<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1998 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = $l3 & 1;
$l3 = $l1 & 1;
$l8 = ($l3) ? (($l3) ? (($l7) ? (0.0) : $l2) : $l2) : $l0;
if (($l3)) { goto B3; }
if (($l7)) { goto B3; }
$l8 = (F22::run($l0, 360.0));
if (((((int)(($l8 < (0.0)))) === 0))) { goto B8; }
$l8 = $l8 + (360.0);
if ((($l8 != (360.0)))) { goto B8; }
$l8 = 0.0;
B8:
$l2 = (F22::run($l2, 360.0));
if (((((int)(($l2 < (0.0)))) === 0))) { goto B18; }
$l2 = $l2 + (360.0);
if ((($l2 != (360.0)))) { goto B18; }
$l2 = 0.0;
B18:
$l0 = $l2 - $l8;
$t8 = $l6 & 255;
if ($t8 === 0) { goto B33; } elseif ($t8 === 1) { goto B32; } elseif ($t8 === 2) { goto B31; } elseif ($t8 === 3) { goto B30; } else { goto B29; }
B33:
if (((((int)(($l0 > (180.0)))) === 0))) { goto B37; }
$l8 = $l8 + (360.0);
goto B29;
B37:
if (((((int)(($l0 < (-180.0)))) === 0))) { goto B29; }
$l2 = $l2 + (360.0);
goto B29;
B32:
if (((((int)(($l0 > (0.0)))) === 0))) { goto B49; }
if ((($l0 < (180.0)))) { goto B48; }
B49:
$l2 = (($l0 > (-180.0))) ? ((($l0 <= (0.0))) ? ($l2 + (360.0)) : $l2) : $l2;
goto B29;
B48:
$l8 = $l8 + (360.0);
goto B29;
B31:
if (((((int)(($l2 < $l8))) === 0))) { goto B29; }
$l2 = $l2 + (360.0);
goto B29;
B30:
if (((((int)(($l8 < $l2))) === 0))) { goto B29; }
$l8 = $l8 + (360.0);
B29:
$l8 = (F22::run(($l5 * $l2) + ($l4 * $l8), 360.0));
if (((((int)(($l8 < (0.0)))) === 0))) { goto B3; }
$l8 = $l8 + (360.0);
if ((($l8 != (360.0)))) { goto B3; }
$l8 = 0.0;
B3:
return $l8;
}
}
