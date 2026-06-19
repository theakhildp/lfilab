FROM python:3.11-slim

RUN pip install --no-cache-dir pyftpdlib

COPY serve.py /serve.py

EXPOSE 21 60000-60010

CMD ["python", "/serve.py"]
