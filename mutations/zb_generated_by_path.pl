# ZB_generated_by_path: A generated PDF is held in memory until the archive closes.
s#if \(!\$this->zip->addFile\(\$tempfile, \$entry\)\) \{#if (!(is_string(\$content) ? \$this->zip->addFromString(\$entry, \$content) : \$this->zip->addFile(\$tempfile, \$entry))) {#s;
