# ZB_signature_errors: A batch that only added lines to errors.txt leaves the signature as it was.
s#\$this->zip->numFiles \. ':' \. \$this->errorssize#\$this->zip->numFiles . ':0'#s;
