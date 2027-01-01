<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F163 {
public static function run($l0) {
$l1 = ($l0 + 4294955007) & 0xFFFFFFFF;
if ((($l1 > 20))) { goto B1; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 1135875)) { goto B0; }
B1:
$l1 = ($l0 + 4294902015) & 0xFFFFFFFF;
if ((($l1 > 30))) { goto B8; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 1174415617)) { goto B0; }
B8:
if ((($l0 === 12539))) { goto B0; }
$s0 = 0;
return $s0;
B0:
return 1;
}
}
