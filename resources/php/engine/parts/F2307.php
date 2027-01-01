<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2307 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadI328U($l0));
$t1 = ($l2 + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { goto B3; } elseif ($t1 === 1) { goto B2; } else { goto B4; }
B4:
if ((($l2 !== 14))) { goto B1; }
$s0 = ((namespace\__loadI328U($l0 + 32))) ? ((($l1 > 1)) ? $l1 : 1) : $l1;
return $s0;
B3:
if (($l1)) { goto B16; }
$s0 = 0;
return $s0;
B16:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if (($l1)) { goto B1; }
namespace\f45(2049184715, 8);
namespace\__trap();
B2:
$l1 = ($l1 - ((int)(($l1 !== 0)))) & 0xFFFFFFFF;
B1:
return $l1;
}
}
