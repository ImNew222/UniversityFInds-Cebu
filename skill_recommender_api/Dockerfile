# Use an official Python runtime as a parent image
FROM python:3.10-slim

# Set the working directory inside the container
WORKDIR /app

# Copy the requirements file into the container at /app
COPY requirements.txt .

# Install any needed packages specified in requirements.txt
RUN pip install --no-cache-dir -r requirements.txt

# Copy your application code (app.py) into the container at /app
COPY app.py .

# Make port 8888 available to the world outside this container
EXPOSE 8888

# Define environment variable for Flask (optional but good)
ENV FLASK_APP=app.py
# ENV FLASK_DEBUG=1 # Uncomment if you want debug mode inside container

# Command to run the app when the container launches
# Use host 0.0.0.0 inside container to be reachable via port mapping
# Use port 8888 to match EXPOSE and your app.run() if you were running directly
CMD ["flask", "run", "--host=0.0.0.0", "--port=8888"]