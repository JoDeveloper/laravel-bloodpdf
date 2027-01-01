<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1271 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l3 = 0;
$l4 = 0.0;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l0 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l7;
if ((($l1 !== $l3))) { goto B21; }
$l7 = $l5;
goto B17;
B21:
$l7 = 7;
$t2 = (namespace\__loadI328U($l8));
if ($t2 === 0) { goto B29; } elseif ($t2 === 1) { goto B28; } else { goto B17; }
B29:
$l9 = (namespace\__loadF64($l8 + 192));
if ((($l9 > $l2))) { goto B17; }
if (((namespace\__loadI328U($l8 + 131)))) { goto B17; }
if ((((($l6 + $l4) + $l9) > $l2))) { goto B42; }
$l7 = $l5;
goto B41;
B42:
if ((($l6 <= (0.0)))) { goto B17; }
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = 0.0;
$l4 = 0.0;
if ((($l5 > 5))) { goto B17; }
B41:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l4 = $l4 + ($l9 + $l6);
$l5 = $l7;
continue 3;
B28:
if ((((namespace\__loadI328U((($l8 + 32) & 0xFFFFFFFF))) === 0))) { goto B17; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = ($l8 + 352) & 0xFFFFFFFF;
if (((((int)(($l4 > (0.0)))) === 0))) { continue 1; }
break;
}
$l6 = (namespace\__loadF64($l8 + 192));
continue 1;
B17:
break;
}
break;
}
return $l7;
}
}
